<?php

namespace App\Services;

use App\Models\AutomationAuditLog;
use App\Models\Service;
use App\Models\ServiceSimcard;
use App\Models\Simcard;
use App\Models\User;
use App\Notifications\PackageExpirationCustomerNotification;
use App\Notifications\PackageLifecycleAdminNotification;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

class PackageLifecycleService
{
    public function __construct(private readonly AutomationAuditLogger $auditLogger) {}

    public function warningCandidates(): Builder
    {
        $targetDate = now(config('app.timezone'))->addDays($this->warningDays())->toDateString();

        return ServiceSimcard::query()
            ->where('status', ServiceSimcard::STATUS_ACTIVE)
            ->whereNotNull('expires_at')
            ->whereNull('expiration_warning_sent_at')
            ->whereDate('expires_at', $targetDate);
    }

    public function expirationCandidates(): Builder
    {
        return ServiceSimcard::query()
            ->whereIn('status', [ServiceSimcard::STATUS_ACTIVE, ServiceSimcard::STATUS_RENEWAL_PENDING])
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now());
    }

    public function activate(
        Simcard $simcard,
        Service $service,
        Carbon $activatedAt,
        ?Carbon $expiresAt,
        bool $autoRenew,
        User $actor,
    ): ServiceSimcard {
        if ($simcard->status !== Simcard::STATUS_ACTIVE || $service->status !== 'Active') {
            throw new DomainException('Only active SIM cards and active services can be linked.');
        }

        if ($expiresAt !== null && $expiresAt->lte($activatedAt)) {
            throw new DomainException('Package expiration must be later than activation.');
        }

        return DB::transaction(function () use ($simcard, $service, $activatedAt, $expiresAt, $autoRenew, $actor): ServiceSimcard {
            $existing = ServiceSimcard::query()
                ->where('simcard_id', $simcard->id)
                ->where('service_id', $service->id)
                ->first();
            if ($existing !== null) {
                throw new DomainException('This service is already linked to the SIM card.');
            }

            $subscription = ServiceSimcard::query()->create([
                'simcard_id' => $simcard->id,
                'service_id' => $service->id,
                'activated_at' => $activatedAt,
                'expires_at' => $expiresAt,
                'auto_renew' => $autoRenew,
                'status' => ServiceSimcard::STATUS_ACTIVE,
            ]);

            $this->auditLogger->record(
                category: 'package_lifecycle',
                eventType: 'package_activated',
                deduplicationKey: "package-activated:{$subscription->id}",
                source: 'admin',
                mode: 'production',
                subject: $subscription,
                actor: $actor,
                after: $this->state($subscription),
                metadata: ['payment_claimed' => false],
            );

            return $subscription;
        });
    }

    public function processExpirationWarning(ServiceSimcard $subscription): bool
    {
        return $this->processEvent(
            $subscription,
            'package_expiration_warning',
            'expiration_warnings_enabled',
            function (ServiceSimcard $locked, bool $mutate): void {
                if ($mutate) {
                    $locked->forceFill(['expiration_warning_sent_at' => now()])->save();
                }
            },
        );
    }

    public function deliverExpirationWarning(ServiceSimcard $subscription): bool
    {
        if (config('awcc_lifecycle.mode') !== 'production'
            || ! config('awcc_lifecycle.packages.expiration_warnings_enabled')
            || ! config('awcc_lifecycle.delivery.database_notifications_enabled')) {
            return false;
        }

        $subscription->loadMissing(['service', 'simcard.customer.user']);
        if ($subscription->expires_at === null || ! $this->isWarningDate($subscription)) {
            return false;
        }

        $cycle = $subscription->expires_at->format('YmdHis');
        $key = "package-customer-notification:{$subscription->id}:{$cycle}:in-app";
        $delivery = AutomationAuditLog::query()->firstOrCreate(
            ['deduplication_key' => $key],
            [
                'category' => 'notification_delivery',
                'event_type' => 'package_notification_pending',
                'subject_type' => $subscription->getMorphClass(),
                'subject_id' => $subscription->id,
                'source' => 'queue_worker',
                'mode' => 'production',
                'metadata' => [
                    'status' => 'Pending',
                    'channel' => 'database',
                    'expiration_cycle' => $subscription->expires_at->toIso8601String(),
                ],
                'occurred_at' => now(),
            ],
        );

        if (($delivery->metadata['status'] ?? null) === 'Delivered') {
            return false;
        }

        $customerUser = $subscription->simcard?->customer?->user;
        if ($customerUser === null || $customerUser->role !== 'Customer' || $customerUser->status !== 'Active') {
            $this->updateDelivery($delivery, 'Failed', 'No active authenticated customer account is linked to this SIM.');

            return false;
        }

        try {
            $customerUser->notify(new PackageExpirationCustomerNotification($subscription));
            $this->updateDelivery($delivery, 'Delivered');

            return true;
        } catch (Throwable $exception) {
            $this->updateDelivery($delivery, 'Failed', $exception->getMessage());
            throw $exception;
        }
    }

    public function renewWithVerifiedPayment(
        ServiceSimcard $subscription,
        Carbon $newExpiration,
        string $verifiedPaymentReference,
        User $actor,
    ): bool {
        if (blank($verifiedPaymentReference)) {
            throw new DomainException('A verified payment reference is required for package renewal.');
        }

        return DB::transaction(function () use ($subscription, $newExpiration, $verifiedPaymentReference, $actor): bool {
            $locked = ServiceSimcard::query()->lockForUpdate()->findOrFail($subscription->id);
            if ($newExpiration->lte($locked->expires_at ?? now())) {
                throw new DomainException('The renewed expiration must be later than the current expiration.');
            }

            $key = "package-renewed:{$locked->id}:{$verifiedPaymentReference}";
            if (AutomationAuditLog::query()->where('deduplication_key', $key)->exists()) {
                return false;
            }

            $before = $this->state($locked);
            $locked->forceFill([
                'expires_at' => $newExpiration,
                'status' => ServiceSimcard::STATUS_ACTIVE,
                'last_renewed_at' => now(),
                'expiration_warning_sent_at' => null,
                'renewal_failed_at' => null,
                'renewal_failure_reason' => null,
            ])->save();

            return $this->auditLogger->record(
                category: 'package_lifecycle',
                eventType: 'package_renewed',
                deduplicationKey: $key,
                source: 'verified_payment_result',
                mode: 'production',
                subject: $locked,
                actor: $actor,
                before: $before,
                after: $this->state($locked),
                metadata: [
                    'payment_reference' => $verifiedPaymentReference,
                    'payment_verified' => true,
                    'balance_deducted_by_lifecycle' => false,
                ],
            );
        });
    }

    public function processExpiration(ServiceSimcard $subscription): bool
    {
        return $this->processEvent(
            $subscription,
            'package_expired',
            'expiration_processing_enabled',
            function (ServiceSimcard $locked, bool $mutate): void {
                if (! $mutate) {
                    return;
                }

                $locked->forceFill(['status' => ServiceSimcard::STATUS_EXPIRED])->save();
            },
        );
    }

    public function recordRenewalFailure(
        ServiceSimcard $subscription,
        string $reason,
        string $verifiedPaymentReference,
        User $actor,
    ): bool {
        if (blank($reason) || blank($verifiedPaymentReference)) {
            throw new DomainException('A verified payment reference and failure reason are required.');
        }

        return DB::transaction(function () use ($subscription, $reason, $verifiedPaymentReference, $actor): bool {
            $locked = ServiceSimcard::query()->lockForUpdate()->findOrFail($subscription->id);
            $key = "package-renewal-failed:{$locked->id}:{$verifiedPaymentReference}";
            if (AutomationAuditLog::query()->where('deduplication_key', $key)->exists()) {
                return false;
            }

            $before = $this->state($locked);
            $locked->forceFill([
                'status' => ServiceSimcard::STATUS_RENEWAL_FAILED,
                'renewal_failed_at' => now(),
                'renewal_failure_reason' => $reason,
            ])->save();

            return $this->auditLogger->record(
                category: 'package_lifecycle',
                eventType: 'renewal_failed',
                deduplicationKey: $key,
                source: 'verified_payment_result',
                mode: 'production',
                subject: $locked,
                actor: $actor,
                before: $before,
                after: $this->state($locked),
                metadata: [
                    'payment_reference' => $verifiedPaymentReference,
                    'payment_success_claimed' => false,
                ],
            );
        });
    }

    private function processEvent(
        ServiceSimcard $subscription,
        string $eventType,
        string $featureFlag,
        callable $mutation,
    ): bool {
        $mode = (string) config('awcc_lifecycle.mode', 'simulation');
        $productionMutation = $mode === 'production'
            && (bool) config("awcc_lifecycle.packages.{$featureFlag}", false);

        $processed = DB::transaction(function () use (
            $subscription,
            $eventType,
            $productionMutation,
            $mutation,
        ): bool {
            $locked = ServiceSimcard::query()->lockForUpdate()->findOrFail($subscription->id);
            if (! $this->eligibleForEvent($locked, $eventType)) {
                return false;
            }

            $expiryKey = $locked->expires_at?->format('YmdHis') ?? 'none';
            $mode = $productionMutation ? 'production' : 'simulation';
            $key = "{$eventType}:{$locked->id}:{$expiryKey}:{$mode}";
            if (AutomationAuditLog::query()->where('deduplication_key', $key)->exists()) {
                return false;
            }

            $before = $this->state($locked);
            $mutation($locked, $productionMutation);

            return $this->auditLogger->record(
                category: 'package_lifecycle',
                eventType: $eventType,
                deduplicationKey: $key,
                source: 'scheduler',
                mode: $mode,
                subject: $locked,
                before: $before,
                after: $this->state($locked),
                metadata: [
                    'mutation_applied' => $productionMutation,
                    'payment_success_claimed' => false,
                    'automatic_renewal_enabled' => (bool) config('awcc_lifecycle.packages.automatic_renewal_enabled', false),
                ],
            );
        });

        if ($processed && config('awcc_lifecycle.delivery.database_notifications_enabled', true)) {
            $this->notifyAdmins($subscription->fresh(), $eventType);
        }

        return $processed;
    }

    private function eligibleForEvent(ServiceSimcard $subscription, string $eventType): bool
    {
        if ($subscription->expires_at === null) {
            return false;
        }

        if ($eventType === 'package_expiration_warning') {
            return $subscription->status === ServiceSimcard::STATUS_ACTIVE
                && $subscription->expiration_warning_sent_at === null
                && $this->isWarningDate($subscription);
        }

        return in_array($subscription->status, [
            ServiceSimcard::STATUS_ACTIVE,
            ServiceSimcard::STATUS_RENEWAL_PENDING,
        ], true) && $subscription->expires_at->lte(now());
    }

    private function notifyAdmins(ServiceSimcard $subscription, string $eventType): void
    {
        User::query()
            ->where('role', 'Admin')
            ->where('status', 'Active')
            ->each(fn (User $admin) => $admin->notify(new PackageLifecycleAdminNotification($subscription, $eventType)));
    }

    private function warningDays(): int
    {
        return (int) config('awcc_lifecycle.packages.warning_days', 3);
    }

    private function isWarningDate(ServiceSimcard $subscription): bool
    {
        $timezone = (string) config('app.timezone', 'Asia/Kabul');
        $targetDate = now($timezone)->addDays($this->warningDays());

        return $subscription->expires_at !== null
            && $subscription->expires_at->clone()->timezone($timezone)->isSameDay($targetDate);
    }

    private function updateDelivery(AutomationAuditLog $delivery, string $status, ?string $failureReason = null): void
    {
        $metadata = $delivery->metadata ?? [];
        $metadata['status'] = $status;
        $metadata['updated_at'] = now()->toIso8601String();
        $metadata['failure_reason'] = $failureReason;

        $delivery->forceFill([
            'event_type' => 'package_notification_'.strtolower($status),
            'metadata' => $metadata,
        ])->save();
    }

    /** @return array<string, mixed> */
    private function state(ServiceSimcard $subscription): array
    {
        return [
            'simcard_id' => $subscription->simcard_id,
            'service_id' => $subscription->service_id,
            'status' => $subscription->status,
            'activated_at' => $subscription->activated_at?->toIso8601String(),
            'expires_at' => $subscription->expires_at?->toIso8601String(),
            'auto_renew' => $subscription->auto_renew,
            'last_renewed_at' => $subscription->last_renewed_at?->toIso8601String(),
            'expiration_warning_sent_at' => $subscription->expiration_warning_sent_at?->toIso8601String(),
            'renewal_failed_at' => $subscription->renewal_failed_at?->toIso8601String(),
        ];
    }
}
