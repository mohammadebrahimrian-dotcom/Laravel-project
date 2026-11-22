<?php

namespace App\Services;

use App\Models\AutomationAuditLog;
use App\Models\Simcard;
use App\Models\User;
use App\Notifications\SimLifecycleAdminNotification;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SimLifecycleService
{
    public function __construct(private readonly AutomationAuditLogger $auditLogger) {}

    public function warningCandidates(): Builder
    {
        return $this->eligibleCandidates()
            ->whereNull('inactivity_warning_sent_at')
            ->where('last_activity_at', '<=', now()->subDays($this->warningDays()));
    }

    public function dormantCandidates(): Builder
    {
        return $this->eligibleCandidates()
            ->whereNull('dormant_candidate_at')
            ->where('last_activity_at', '<=', now()->subDays($this->dormantDays()));
    }

    public function recordVerifiedActivity(
        Simcard $simcard,
        Carbon $occurredAt,
        string $source,
        string $reference,
        ?User $actor = null,
    ): bool {
        $authorizedSources = config('awcc_lifecycle.sim.authorized_activity_sources', []);
        if (config('awcc_lifecycle.mode') !== 'production'
            || ! config('awcc_lifecycle.sim.activity_import_enabled')
            || ! in_array($source, $authorizedSources, true)
            || blank($reference)) {
            throw new DomainException('SIM activity was rejected because its source is not authorized for production updates.');
        }

        return DB::transaction(function () use ($simcard, $occurredAt, $source, $reference, $actor): bool {
            $locked = Simcard::query()->lockForUpdate()->findOrFail($simcard->id);
            $deduplicationKey = "sim-activity:{$locked->id}:{$source}:{$reference}";

            if (AutomationAuditLog::query()->where('deduplication_key', $deduplicationKey)->exists()
                || ($locked->last_activity_at !== null && $occurredAt->lte($locked->last_activity_at))) {
                return false;
            }

            $before = $this->state($locked);
            $locked->forceFill([
                'last_activity_at' => $occurredAt,
                'last_activity_source' => $source,
                'last_activity_verified_at' => now(),
                'inactivity_warning_sent_at' => null,
                'dormant_candidate_at' => null,
                'inactivation_approved_at' => null,
                'inactivation_approved_by' => null,
            ])->save();

            return $this->auditLogger->record(
                category: 'sim_lifecycle',
                eventType: 'verified_activity_recorded',
                deduplicationKey: $deduplicationKey,
                source: $source,
                mode: 'production',
                subject: $locked,
                actor: $actor,
                before: $before,
                after: $this->state($locked),
                metadata: ['reference' => $reference],
            );
        });
    }

    public function processWarning(Simcard $simcard): bool
    {
        return $this->processLifecycleEvent(
            $simcard,
            'inactivity_warning',
            $this->warningDays(),
            'inactivity_warning_sent_at',
            'warnings_enabled',
        );
    }

    public function processDormantCandidate(Simcard $simcard): bool
    {
        return $this->processLifecycleEvent(
            $simcard,
            'dormant_candidate_detected',
            $this->dormantDays(),
            'dormant_candidate_at',
            'dormant_detection_enabled',
        );
    }

    public function automaticInactivationEnabled(): bool
    {
        return config('awcc_lifecycle.mode') === 'production'
            && (bool) config('awcc_lifecycle.sim.automatic_inactivation_enabled', false);
    }

    public function isEligibleForApprovedInactivation(Simcard $simcard): bool
    {
        return $this->automaticInactivationEnabled()
            && $simcard->status === Simcard::STATUS_ACTIVE
            && ! $simcard->automatic_inactivation_exempt
            && $simcard->dormant_candidate_at !== null
            && $simcard->inactivation_approved_at !== null
            && $simcard->inactivation_approved_by !== null
            && $simcard->dormant_candidate_at->lte(
                now()->subDays((int) config('awcc_lifecycle.sim.grace_days', 30)),
            );
    }

    private function eligibleCandidates(): Builder
    {
        return Simcard::query()
            ->where('status', Simcard::STATUS_ACTIVE)
            ->where('automatic_inactivation_exempt', false)
            ->whereNotNull('last_activity_at')
            ->whereNotNull('last_activity_verified_at');
    }

    private function processLifecycleEvent(
        Simcard $simcard,
        string $eventType,
        int $thresholdDays,
        string $timestampColumn,
        string $featureFlag,
    ): bool {
        $mode = (string) config('awcc_lifecycle.mode', 'simulation');
        $productionMutation = $mode === 'production'
            && (bool) config("awcc_lifecycle.sim.{$featureFlag}", false);

        $processed = DB::transaction(function () use (
            $simcard,
            $eventType,
            $thresholdDays,
            $timestampColumn,
            $mode,
            $productionMutation,
        ): bool {
            $locked = Simcard::query()->lockForUpdate()->findOrFail($simcard->id);
            if (! $this->isEligible($locked, $thresholdDays, $timestampColumn)) {
                return false;
            }

            $activityKey = $locked->last_activity_at->format('YmdHis');
            $deduplicationKey = "{$eventType}:{$locked->id}:{$activityKey}:{$mode}";
            if (AutomationAuditLog::query()->where('deduplication_key', $deduplicationKey)->exists()) {
                return false;
            }

            $before = $this->state($locked);
            if ($productionMutation) {
                $locked->forceFill([$timestampColumn => now()])->save();
            }

            return $this->auditLogger->record(
                category: 'sim_lifecycle',
                eventType: $eventType,
                deduplicationKey: $deduplicationKey,
                source: 'scheduler',
                mode: $productionMutation ? 'production' : 'simulation',
                subject: $locked,
                before: $before,
                after: $this->state($locked),
                metadata: [
                    'threshold_days' => $thresholdDays,
                    'mutation_applied' => $productionMutation,
                    'automatic_inactivation_enabled' => $this->automaticInactivationEnabled(),
                ],
            );
        });

        if ($processed && config('awcc_lifecycle.delivery.database_notifications_enabled', true)) {
            $this->notifyAdmins($simcard->fresh(), $eventType);
        }

        return $processed;
    }

    private function isEligible(Simcard $simcard, int $thresholdDays, string $timestampColumn): bool
    {
        return $simcard->status === Simcard::STATUS_ACTIVE
            && ! $simcard->automatic_inactivation_exempt
            && $simcard->last_activity_at !== null
            && $simcard->last_activity_verified_at !== null
            && $simcard->last_activity_at->lte(now()->subDays($thresholdDays))
            && $simcard->{$timestampColumn} === null;
    }

    private function notifyAdmins(Simcard $simcard, string $eventType): void
    {
        User::query()
            ->where('role', 'Admin')
            ->where('status', 'Active')
            ->each(fn (User $admin) => $admin->notify(new SimLifecycleAdminNotification($simcard, $eventType)));
    }

    private function warningDays(): int
    {
        return (int) config('awcc_lifecycle.sim.warning_days', 75);
    }

    private function dormantDays(): int
    {
        return (int) config('awcc_lifecycle.sim.dormant_days', 90);
    }

    /** @return array<string, mixed> */
    private function state(Simcard $simcard): array
    {
        return [
            'status' => $simcard->status,
            'last_activity_at' => $simcard->last_activity_at?->toIso8601String(),
            'last_activity_source' => $simcard->last_activity_source,
            'inactivity_warning_sent_at' => $simcard->inactivity_warning_sent_at?->toIso8601String(),
            'dormant_candidate_at' => $simcard->dormant_candidate_at?->toIso8601String(),
            'automatic_inactivation_exempt' => $simcard->automatic_inactivation_exempt,
        ];
    }
}
