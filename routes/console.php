<?php

use App\Contracts\SimActivityProvider;
use App\Jobs\GenerateDailyBillingReport;
use App\Jobs\GenerateLifecycleAuditReport;
use App\Jobs\NotifyAdminsOfOverdueBilling;
use App\Jobs\ProcessPackageExpiration;
use App\Jobs\ProcessPackageExpirationWarning;
use App\Jobs\ProcessSimDormantCandidate;
use App\Jobs\ProcessSimInactivityWarning;
use App\Jobs\SendBillingDueNotification;
use App\Models\Billing;
use App\Models\Simcard;
use App\Models\User;
use App\Services\PackageLifecycleService;
use App\Services\SimLifecycleService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Console\Command\Command;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('awcc:automation-heartbeat', function (): int {
    $this->info('Processed 0 records. Scheduler heartbeat completed safely.');

    return Command::SUCCESS;
})->purpose('Record a non-destructive Laravel scheduler heartbeat');

Artisan::command('awcc:make-admin {email}', function (string $email): int {
    $user = User::where('email', $email)->first();
    if ($user === null) {
        $this->error('No registered user exists with that email address.');

        return Command::FAILURE;
    }

    $password = $this->secret('Set the administrator password');
    $confirmation = $this->secret('Confirm the administrator password');
    if (blank($password) || blank($confirmation) || ! hash_equals((string) $password, (string) $confirmation) || strlen((string) $password) < 8) {
        $this->error('Passwords must match and contain at least 8 characters.');

        return Command::FAILURE;
    }

    $user->forceFill([
        'role' => 'Admin',
        'status' => 'Active',
        'password' => Hash::make($password),
    ])->save();
    $this->info("{$user->email} is now an active administrator.");

    return Command::SUCCESS;
})->purpose('Promote a registered AWCC user to administrator');

Artisan::command('awcc:billing-update-overdue-statuses', function (): int {
    $today = today()->toDateString();
    $markedOverdue = Billing::query()
        ->eligibleForOverdue()
        ->update(['status' => Billing::STATUS_OVERDUE]);
    $restoredPending = Billing::query()
        ->where('status', Billing::STATUS_OVERDUE)
        ->where(function ($query) use ($today): void {
            $query->whereNull('due_date')
                ->orWhereDate('due_date', '>=', $today);
        })
        ->update(['status' => Billing::STATUS_PENDING]);
    $updated = $markedOverdue + $restoredPending;

    $this->info("Updated {$updated} billing status(es).");

    return Command::SUCCESS;
})->purpose('Mark past-due pending bills as overdue');

Artisan::command('awcc:billing-overdue-notifications {--dispatch : Queue in-app notifications for eligible bills}', function (): int {
    $cycleDate = today()->toDateString();
    $bills = Billing::query()
        ->eligibleForOverdueReminder()
        ->orderBy('id')
        ->get(['id', 'customer_name', 'due_date']);

    if (! $this->option('dispatch')) {
        $this->info("Dry run: {$bills->count()} overdue unpaid bill(s) for {$cycleDate}.");
        $bills->each(fn (Billing $bill) => $this->line(
            "Bill #{$bill->id}: {$bill->customer_name}, due {$bill->due_date?->toDateString()}",
        ));

        return Command::SUCCESS;
    }

    $bills->each(fn (Billing $bill) => NotifyAdminsOfOverdueBilling::dispatch($bill->id, $cycleDate));
    $this->info("Queued {$bills->count()} overdue bill notification job(s) for {$cycleDate}.");

    return Command::SUCCESS;
})->purpose('Preview overdue bills or queue in-app Admin notifications');

Artisan::command('awcc:sim-activity-validate', function (
    SimActivityProvider $provider,
    SimLifecycleService $service,
): int {
    if (config('awcc_lifecycle.mode') !== 'production'
        || ! config('awcc_lifecycle.sim.activity_import_enabled')) {
        $this->info('SIM activity validation is safely disabled; lifecycle mode is simulation-only.');

        return Command::SUCCESS;
    }

    if (! Schema::hasColumn('simcards', 'last_activity_at')) {
        $this->warn('SIM lifecycle migrations are pending; no records changed.');

        return Command::SUCCESS;
    }

    $authorizedSources = config('awcc_lifecycle.sim.authorized_activity_sources', []);
    if (! in_array($provider->source(), $authorizedSources, true)) {
        $this->warn("SIM activity provider [{$provider->source()}] is not authorized; no records changed.");

        return Command::SUCCESS;
    }

    $processed = 0;
    foreach ($provider->activities() as $activity) {
        $simcard = Simcard::query()->find($activity->simcardId);
        if ($simcard !== null && $service->recordVerifiedActivity(
            $simcard,
            $activity->occurredAt,
            $activity->source,
            $activity->reference,
        )) {
            $processed++;
        }
    }

    $this->info("Validated {$processed} verified SIM activity event(s).");

    return Command::SUCCESS;
})->purpose('Validate SIM activity from the configured authorized provider');

Artisan::command('awcc:sim-inactivity-warnings', function (SimLifecycleService $service): int {
    if (! config('awcc_lifecycle.sim.warnings_enabled')) {
        $this->info('SIM inactivity warnings are disabled by configuration.');

        return Command::SUCCESS;
    }

    if (! Schema::hasColumn('simcards', 'last_activity_at')) {
        $this->warn('SIM lifecycle migrations are pending; no jobs queued.');

        return Command::SUCCESS;
    }

    $count = 0;
    $service->warningCandidates()->select(['id', 'last_activity_at'])->chunkById(100, function ($simcards) use (&$count): void {
        foreach ($simcards as $simcard) {
            ProcessSimInactivityWarning::dispatch($simcard->id, $simcard->last_activity_at->format('YmdHis'));
            $count++;
        }
    });
    $this->info("Queued {$count} SIM inactivity warning evaluation(s).");

    return Command::SUCCESS;
})->purpose('Queue duplicate-safe SIM inactivity warning evaluations');

Artisan::command('awcc:sim-dormant-candidates', function (SimLifecycleService $service): int {
    if (! config('awcc_lifecycle.sim.dormant_detection_enabled')) {
        $this->info('SIM dormant candidate detection is disabled by configuration.');

        return Command::SUCCESS;
    }

    if (! Schema::hasColumn('simcards', 'dormant_candidate_at')) {
        $this->warn('SIM lifecycle migrations are pending; no jobs queued.');

        return Command::SUCCESS;
    }

    $count = 0;
    $service->dormantCandidates()->select(['id', 'last_activity_at'])->chunkById(100, function ($simcards) use (&$count): void {
        foreach ($simcards as $simcard) {
            ProcessSimDormantCandidate::dispatch($simcard->id, $simcard->last_activity_at->format('YmdHis'));
            $count++;
        }
    });
    $this->info("Queued {$count} dormant candidate evaluation(s); no SIM deactivation was requested.");

    return Command::SUCCESS;
})->purpose('Detect dormant SIM candidates without deactivating real SIMs');

Artisan::command('awcc:package-expiration-reminders', function (PackageLifecycleService $service): int {
    if (! config('awcc_lifecycle.packages.expiration_warnings_enabled')) {
        $this->info('Package expiration reminders are disabled by configuration.');

        return Command::SUCCESS;
    }

    if (! Schema::hasTable('service_simcard')) {
        $this->warn('Package lifecycle migrations are pending; no jobs queued.');

        return Command::SUCCESS;
    }

    $count = 0;
    $service->warningCandidates()->select(['id', 'expires_at'])->chunkById(100, function ($subscriptions) use (&$count): void {
        foreach ($subscriptions as $subscription) {
            ProcessPackageExpirationWarning::dispatch($subscription->id, $subscription->expires_at->format('YmdHis'));
            $count++;
        }
    });
    $this->info("Queued {$count} package expiration warning evaluation(s).");

    return Command::SUCCESS;
})->purpose('Queue duplicate-safe package expiration warning evaluations');

Artisan::command('awcc:package-expire', function (PackageLifecycleService $service): int {
    if (! config('awcc_lifecycle.packages.expiration_processing_enabled')) {
        $this->info('Package expiration processing is disabled by configuration.');

        return Command::SUCCESS;
    }

    if (! Schema::hasTable('service_simcard')) {
        $this->warn('Package lifecycle migrations are pending; no jobs queued.');

        return Command::SUCCESS;
    }

    $count = 0;
    $service->expirationCandidates()->select(['id', 'expires_at'])->chunkById(100, function ($subscriptions) use (&$count): void {
        foreach ($subscriptions as $subscription) {
            ProcessPackageExpiration::dispatch($subscription->id, $subscription->expires_at->format('YmdHis'));
            $count++;
        }
    });
    $this->info("Queued {$count} package expiration evaluation(s); no paid renewal was attempted.");

    return Command::SUCCESS;
})->purpose('Expire eligible packages without charging or claiming payment');

Schedule::command('awcc:billing-update-overdue-statuses')
    ->name('awcc:update-overdue-billing-statuses')
    ->dailyAt('00:05')
    ->timezone(config('app.timezone'))
    ->withoutOverlapping();

Schedule::call(function (): void {
    if (! config('services.awcc.billing_email_reminders')) {
        return;
    }

    Billing::query()
        ->with('customer')
        ->whereIn('status', [Billing::STATUS_PENDING, Billing::STATUS_OVERDUE])
        ->whereNotNull('due_date')
        ->whereDate('due_date', '<=', now()->toDateString())
        ->whereNull('notified_at')
        ->whereHas('customer')
        ->get()
        ->each(fn (Billing $bill) => SendBillingDueNotification::dispatch($bill->id));
})->name('awcc:notify-due-bills')->dailyAt('08:00')->withoutOverlapping();

Schedule::call(function (): void {
    $reminderDate = today()->toDateString();

    Billing::query()
        ->eligibleForOverdueReminder()
        ->select('id')
        ->orderBy('id')
        ->chunkById(100, function ($bills) use ($reminderDate): void {
            $bills->each(fn (Billing $bill) => NotifyAdminsOfOverdueBilling::dispatch($bill->id, $reminderDate));
        });
})->name('awcc:notify-overdue-admins')->dailyAt('08:00')->withoutOverlapping();

Schedule::job(new GenerateDailyBillingReport)
    ->name('awcc:daily-billing-report')
    ->dailyAt('23:55')
    ->withoutOverlapping();

Schedule::command('awcc:sim-activity-validate')
    ->name('awcc:sim-activity-validate')
    ->dailyAt('01:00')
    ->timezone(config('app.timezone'))
    ->onOneServer()
    ->withoutOverlapping()
    ->storeOutput()
    ->when(fn (): bool => Schema::hasColumn('simcards', 'last_activity_at'));

Schedule::command('awcc:sim-inactivity-warnings')
    ->name('awcc:sim-inactivity-warnings')
    ->dailyAt('01:15')
    ->timezone(config('app.timezone'))
    ->onOneServer()
    ->withoutOverlapping()
    ->storeOutput()
    ->when(fn (): bool => Schema::hasColumn('simcards', 'last_activity_at'));

Schedule::command('awcc:sim-dormant-candidates')
    ->name('awcc:sim-dormant-candidates')
    ->dailyAt('01:30')
    ->timezone(config('app.timezone'))
    ->onOneServer()
    ->withoutOverlapping()
    ->storeOutput()
    ->when(fn (): bool => Schema::hasColumn('simcards', 'dormant_candidate_at'));

Schedule::command('awcc:package-expiration-reminders')
    ->name('awcc:package-expiration-reminders')
    ->dailyAt('02:00')
    ->timezone(config('app.timezone'))
    ->onOneServer()
    ->withoutOverlapping()
    ->storeOutput()
    ->when(fn (): bool => Schema::hasTable('service_simcard'));

Schedule::command('awcc:package-expire')
    ->name('awcc:package-expire')
    ->dailyAt('02:15')
    ->timezone(config('app.timezone'))
    ->onOneServer()
    ->withoutOverlapping()
    ->storeOutput()
    ->when(fn (): bool => Schema::hasTable('service_simcard'));

Schedule::job(new GenerateLifecycleAuditReport)
    ->name('awcc:lifecycle-audit-report')
    ->dailyAt('23:40')
    ->timezone(config('app.timezone'))
    ->onOneServer()
    ->withoutOverlapping()
    ->when(fn (): bool => Schema::hasTable('automation_audit_logs'));

Schedule::command('awcc:automation-heartbeat')
    ->name('awcc:automation-heartbeat')
    ->everyMinute()
    ->timezone(config('app.timezone'))
    ->withoutOverlapping()
    ->storeOutput();
