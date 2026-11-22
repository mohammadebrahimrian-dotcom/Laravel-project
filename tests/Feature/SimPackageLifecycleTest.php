<?php

namespace Tests\Feature;

use App\Jobs\ProcessPackageExpirationWarning;
use App\Models\AutomationAuditLog;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceSimcard;
use App\Models\Simcard;
use App\Models\User;
use App\Services\PackageLifecycleService;
use App\Services\SimLifecycleService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SimPackageLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_authorized_verified_activity_updates_a_sim_and_cancels_pending_actions(): void
    {
        config([
            'awcc_lifecycle.mode' => 'production',
            'awcc_lifecycle.sim.activity_import_enabled' => true,
            'awcc_lifecycle.sim.authorized_activity_sources' => ['authorized-cdr'],
        ]);
        $simcard = Simcard::factory()->create([
            'status' => Simcard::STATUS_ACTIVE,
            'last_activity_at' => now()->subDays(100),
            'last_activity_source' => 'authorized-cdr',
            'last_activity_verified_at' => now()->subDays(100),
            'inactivity_warning_sent_at' => now()->subDays(20),
            'dormant_candidate_at' => now()->subDays(10),
            'inactivation_approved_at' => now()->subDay(),
            'automatic_inactivation_exempt' => false,
        ]);
        $service = app(SimLifecycleService::class);

        try {
            $service->recordVerifiedActivity($simcard, now(), 'manual-form', 'unverified-1');
            $this->fail('Unverified activity should be rejected.');
        } catch (DomainException) {
            $this->assertTrue(true);
        }
        $this->assertNotNull($simcard->fresh()->dormant_candidate_at);

        $this->assertTrue($service->recordVerifiedActivity(
            $simcard,
            now(),
            'authorized-cdr',
            'cdr-event-1001',
        ));
        $fresh = $simcard->fresh();
        $this->assertSame('authorized-cdr', $fresh->last_activity_source);
        $this->assertNull($fresh->inactivity_warning_sent_at);
        $this->assertNull($fresh->dormant_candidate_at);
        $this->assertNull($fresh->inactivation_approved_at);
        $this->assertSame(Simcard::STATUS_ACTIVE, $fresh->status);
        $this->assertDatabaseHas('automation_audit_logs', [
            'event_type' => 'verified_activity_recorded',
            'mode' => 'production',
        ]);
    }

    public function test_75_day_warning_is_idempotent_and_never_deactivates_the_sim(): void
    {
        Notification::fake();
        config([
            'awcc_lifecycle.mode' => 'production',
            'awcc_lifecycle.sim.warnings_enabled' => true,
        ]);
        User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $simcard = Simcard::factory()->create([
            'status' => Simcard::STATUS_ACTIVE,
            'last_activity_at' => now()->subDays(76),
            'last_activity_verified_at' => now()->subDays(76),
            'automatic_inactivation_exempt' => false,
        ]);
        $service = app(SimLifecycleService::class);

        $this->assertTrue($service->processWarning($simcard));
        $this->assertFalse($service->processWarning($simcard->fresh()));

        $fresh = $simcard->fresh();
        $this->assertNotNull($fresh->inactivity_warning_sent_at);
        $this->assertSame(Simcard::STATUS_ACTIVE, $fresh->status);
        $this->assertSame(1, AutomationAuditLog::query()->where('event_type', 'inactivity_warning')->count());
    }

    public function test_90_day_detection_only_marks_a_dormant_candidate(): void
    {
        Notification::fake();
        config([
            'awcc_lifecycle.mode' => 'production',
            'awcc_lifecycle.sim.dormant_detection_enabled' => true,
            'awcc_lifecycle.sim.automatic_inactivation_enabled' => false,
        ]);
        $simcard = Simcard::factory()->create([
            'status' => Simcard::STATUS_ACTIVE,
            'last_activity_at' => now()->subDays(91),
            'last_activity_verified_at' => now()->subDays(91),
            'automatic_inactivation_exempt' => false,
        ]);

        $this->assertTrue(app(SimLifecycleService::class)->processDormantCandidate($simcard));

        $fresh = $simcard->fresh();
        $this->assertNotNull($fresh->dormant_candidate_at);
        $this->assertSame(Simcard::STATUS_ACTIVE, $fresh->status);
        $this->assertNull($fresh->inactivated_at);
        $this->assertFalse(app(SimLifecycleService::class)->isEligibleForApprovedInactivation($fresh));
    }

    public function test_exempt_and_unverified_sims_are_never_candidates(): void
    {
        $exempt = Simcard::factory()->create([
            'last_activity_at' => now()->subYear(),
            'last_activity_verified_at' => now()->subYear(),
            'automatic_inactivation_exempt' => true,
        ]);
        $unverified = Simcard::factory()->create([
            'last_activity_at' => now()->subYear(),
            'last_activity_verified_at' => null,
            'automatic_inactivation_exempt' => false,
        ]);
        $service = app(SimLifecycleService::class);

        $this->assertFalse($service->warningCandidates()->whereKey($exempt->id)->exists());
        $this->assertFalse($service->warningCandidates()->whereKey($unverified->id)->exists());
        $this->assertFalse($service->dormantCandidates()->whereKey($exempt->id)->exists());
        $this->assertFalse($service->dormantCandidates()->whereKey($unverified->id)->exists());
    }

    public function test_simcards_and_services_have_a_real_many_to_many_package_relationship(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $simcard = Simcard::factory()->create(['status' => Simcard::STATUS_ACTIVE]);
        $service = Service::factory()->create(['status' => 'Active']);

        $subscription = app(PackageLifecycleService::class)->activate(
            $simcard,
            $service,
            now(),
            now()->addMonth(),
            false,
            $admin,
        );

        $this->assertTrue($simcard->services()->whereKey($service->id)->exists());
        $this->assertTrue($service->simcards()->whereKey($simcard->id)->exists());
        $this->assertSame(ServiceSimcard::STATUS_ACTIVE, $subscription->status);
        $this->assertNotNull($simcard->services()->first()->pivot->activated_at);
        $this->assertDatabaseHas('automation_audit_logs', ['event_type' => 'package_activated']);

        $this->expectException(DomainException::class);
        app(PackageLifecycleService::class)->activate(
            $simcard,
            $service,
            now(),
            now()->addMonth(),
            false,
            $admin,
        );
    }

    public function test_package_warning_and_expiration_are_duplicate_safe(): void
    {
        Notification::fake();
        config([
            'awcc_lifecycle.mode' => 'production',
            'awcc_lifecycle.packages.expiration_warnings_enabled' => true,
            'awcc_lifecycle.packages.expiration_processing_enabled' => true,
            'awcc_lifecycle.packages.automatic_renewal_enabled' => false,
        ]);
        $simcard = Simcard::factory()->create(['status' => Simcard::STATUS_ACTIVE]);
        $service = Service::factory()->create(['status' => 'Active']);
        $warning = ServiceSimcard::query()->create([
            'simcard_id' => $simcard->id,
            'service_id' => $service->id,
            'activated_at' => now()->subMonth(),
            'expires_at' => now()->addDays(3),
            'status' => ServiceSimcard::STATUS_ACTIVE,
            'auto_renew' => false,
        ]);
        $lifecycle = app(PackageLifecycleService::class);

        $this->assertTrue($lifecycle->processExpirationWarning($warning));
        $this->assertFalse($lifecycle->processExpirationWarning($warning->fresh()));
        $this->assertNotNull($warning->fresh()->expiration_warning_sent_at);

        $warning->forceFill(['expires_at' => now()->subMinute()])->save();
        $this->assertTrue($lifecycle->processExpiration($warning->fresh()));
        $this->assertFalse($lifecycle->processExpiration($warning->fresh()));
        $this->assertSame(ServiceSimcard::STATUS_EXPIRED, $warning->fresh()->status);
        $this->assertSame(1, AutomationAuditLog::query()->where('event_type', 'package_expired')->count());
    }

    public function test_auto_renew_package_never_claims_payment_or_extends_expiration(): void
    {
        Notification::fake();
        config([
            'awcc_lifecycle.mode' => 'production',
            'awcc_lifecycle.packages.expiration_processing_enabled' => true,
            'awcc_lifecycle.packages.automatic_renewal_enabled' => false,
        ]);
        $originalExpiry = now()->subMinute()->startOfSecond();
        $subscription = ServiceSimcard::query()->create([
            'simcard_id' => Simcard::factory()->create()->id,
            'service_id' => Service::factory()->create()->id,
            'activated_at' => now()->subMonth(),
            'expires_at' => $originalExpiry,
            'status' => ServiceSimcard::STATUS_ACTIVE,
            'auto_renew' => true,
        ]);

        $this->assertTrue(app(PackageLifecycleService::class)->processExpiration($subscription));

        $fresh = $subscription->fresh();
        $this->assertSame(ServiceSimcard::STATUS_EXPIRED, $fresh->status);
        $this->assertTrue($fresh->expires_at->equalTo($originalExpiry));
        $this->assertNull($fresh->last_renewed_at);
    }

    public function test_exact_three_calendar_day_package_reminder_reaches_linked_customer_once(): void
    {
        config([
            'app.timezone' => 'Asia/Kabul',
            'awcc_lifecycle.mode' => 'production',
            'awcc_lifecycle.packages.expiration_warnings_enabled' => true,
            'awcc_lifecycle.delivery.database_notifications_enabled' => true,
        ]);
        $customerUser = User::factory()->create(['role' => 'Customer', 'status' => 'Active']);
        $customer = Customer::factory()->create(['user_id' => $customerUser->id]);
        $simcard = Simcard::factory()->for($customer)->create(['status' => Simcard::STATUS_ACTIVE]);
        $subscription = ServiceSimcard::query()->create([
            'simcard_id' => $simcard->id,
            'service_id' => Service::factory()->create(['status' => 'Active'])->id,
            'activated_at' => now()->subMonth(),
            'expires_at' => now('Asia/Kabul')->addDays(3)->setTime(23, 30),
            'status' => ServiceSimcard::STATUS_ACTIVE,
            'auto_renew' => false,
        ]);
        $tooEarly = ServiceSimcard::query()->create([
            'simcard_id' => Simcard::factory()->for($customer)->create()->id,
            'service_id' => Service::factory()->create(['status' => 'Active'])->id,
            'activated_at' => now()->subMonth(),
            'expires_at' => now('Asia/Kabul')->addDays(4),
            'status' => ServiceSimcard::STATUS_ACTIVE,
            'auto_renew' => false,
        ]);
        $lifecycle = app(PackageLifecycleService::class);

        $this->assertTrue($lifecycle->warningCandidates()->whereKey($subscription->id)->exists());
        $this->assertFalse($lifecycle->warningCandidates()->whereKey($tooEarly->id)->exists());

        $job = new ProcessPackageExpirationWarning($subscription->id, $subscription->expires_at->format('YmdHis'));
        $job->handle($lifecycle);
        $job->handle($lifecycle);

        $this->assertNotNull($subscription->fresh()->expiration_warning_sent_at);
        $this->assertSame(1, $customerUser->notifications()->count());
        $this->assertDatabaseHas('automation_audit_logs', [
            'category' => 'notification_delivery',
            'event_type' => 'package_notification_delivered',
        ]);
        $this->assertSame(1, AutomationAuditLog::query()
            ->where('category', 'notification_delivery')
            ->where('subject_id', $subscription->id)
            ->count());
    }

    public function test_verified_renewal_resets_warning_and_uses_new_expiration_cycle(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $oldExpiration = now()->addDays(3)->startOfSecond();
        $newExpiration = now()->addMonth()->startOfSecond();
        $subscription = ServiceSimcard::query()->create([
            'simcard_id' => Simcard::factory()->create()->id,
            'service_id' => Service::factory()->create()->id,
            'activated_at' => now()->subMonth(),
            'expires_at' => $oldExpiration,
            'expiration_warning_sent_at' => now(),
            'status' => ServiceSimcard::STATUS_ACTIVE,
            'auto_renew' => false,
        ]);
        $lifecycle = app(PackageLifecycleService::class);

        $this->assertTrue($lifecycle->renewWithVerifiedPayment(
            $subscription,
            $newExpiration,
            'verified-payment-9001',
            $admin,
        ));
        $this->assertFalse($lifecycle->renewWithVerifiedPayment(
            $subscription->fresh(),
            $newExpiration->copy()->addDay(),
            'verified-payment-9001',
            $admin,
        ));

        $fresh = $subscription->fresh();
        $this->assertTrue($fresh->expires_at->equalTo($newExpiration));
        $this->assertNull($fresh->expiration_warning_sent_at);
        $this->assertSame(ServiceSimcard::STATUS_ACTIVE, $fresh->status);
        $this->assertNotNull($fresh->last_renewed_at);
        $this->assertDatabaseHas('automation_audit_logs', [
            'event_type' => 'package_renewed',
            'mode' => 'production',
        ]);
    }

    public function test_verified_renewal_failure_is_recorded_once_without_claiming_payment(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $subscription = ServiceSimcard::query()->create([
            'simcard_id' => Simcard::factory()->create()->id,
            'service_id' => Service::factory()->create()->id,
            'activated_at' => now()->subMonth(),
            'expires_at' => now()->subMinute(),
            'status' => ServiceSimcard::STATUS_RENEWAL_PENDING,
            'auto_renew' => true,
        ]);
        $lifecycle = app(PackageLifecycleService::class);

        $this->assertTrue($lifecycle->recordRenewalFailure(
            $subscription,
            'Verified payment was declined.',
            'payment-result-5001',
            $admin,
        ));
        $this->assertFalse($lifecycle->recordRenewalFailure(
            $subscription->fresh(),
            'Verified payment was declined.',
            'payment-result-5001',
            $admin,
        ));

        $fresh = $subscription->fresh();
        $this->assertSame(ServiceSimcard::STATUS_RENEWAL_FAILED, $fresh->status);
        $this->assertNotNull($fresh->renewal_failed_at);
        $this->assertNull($fresh->last_renewed_at);
        $this->assertDatabaseCount('automation_audit_logs', 1);
    }

    public function test_simulation_mode_records_decisions_without_mutating_lifecycle_state(): void
    {
        Notification::fake();
        config([
            'awcc_lifecycle.mode' => 'simulation',
            'awcc_lifecycle.sim.warnings_enabled' => true,
            'awcc_lifecycle.packages.expiration_processing_enabled' => true,
        ]);
        $simcard = Simcard::factory()->create([
            'status' => Simcard::STATUS_ACTIVE,
            'last_activity_at' => now()->subDays(80),
            'last_activity_verified_at' => now()->subDays(80),
            'automatic_inactivation_exempt' => false,
        ]);
        $subscription = ServiceSimcard::query()->create([
            'simcard_id' => $simcard->id,
            'service_id' => Service::factory()->create()->id,
            'activated_at' => now()->subMonth(),
            'expires_at' => now()->subMinute(),
            'status' => ServiceSimcard::STATUS_ACTIVE,
            'auto_renew' => false,
        ]);

        $this->assertTrue(app(SimLifecycleService::class)->processWarning($simcard));
        $this->assertTrue(app(PackageLifecycleService::class)->processExpiration($subscription));

        $this->assertNull($simcard->fresh()->inactivity_warning_sent_at);
        $this->assertSame(ServiceSimcard::STATUS_ACTIVE, $subscription->fresh()->status);
        $this->assertSame(2, AutomationAuditLog::query()->where('mode', 'simulation')->count());
    }

    public function test_only_admin_can_activate_packages(): void
    {
        $this->withoutMiddleware(ThrottleRequests::class);

        $simcard = Simcard::factory()->create(['status' => Simcard::STATUS_ACTIVE]);
        $service = Service::factory()->create(['status' => 'Active']);
        $payload = [
            'service_id' => $service->id,
            'activated_at' => now()->toDateTimeString(),
            'expires_at' => now()->addMonth()->toDateTimeString(),
        ];

        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $this->actingAs($admin)
            ->post(route('simcards.packages.store', $simcard), $payload)
            ->assertRedirect(route('simcards.show', $simcard));
        $this->assertDatabaseHas('service_simcard', [
            'simcard_id' => $simcard->id,
            'service_id' => $service->id,
            'status' => ServiceSimcard::STATUS_ACTIVE,
        ]);
    }

    public function test_non_admins_cannot_activate_sim_packages(): void
    {
        $simcard = Simcard::factory()->create();
        $service = Service::factory()->create();
        $payload = [
            'service_id' => $service->id,
            'activated_at' => now()->toDateTimeString(),
            'expires_at' => now()->addMonth()->toDateTimeString(),
        ];

        foreach (['Employee', 'Customer'] as $role) {
            $user = User::factory()->create(['role' => $role, 'status' => 'Active']);
            $this->actingAs($user)
                ->post(route('simcards.packages.store', $simcard), $payload)
                ->assertForbidden();
        }

        $this->assertDatabaseCount('service_simcard', 0);
    }

    public function test_scheduler_registers_all_lifecycle_tasks(): void
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('awcc:sim-activity-validate')
            ->expectsOutputToContain('awcc:sim-inactivity-warnings')
            ->expectsOutputToContain('awcc:sim-dormant-candidates')
            ->expectsOutputToContain('awcc:package-expiration-reminders')
            ->expectsOutputToContain('awcc:package-expire')
            ->expectsOutputToContain('awcc:lifecycle-audit-report')
            ->assertExitCode(0);
    }
}
