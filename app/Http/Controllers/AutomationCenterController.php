<?php

namespace App\Http\Controllers;

use App\Models\AutomationAuditLog;
use App\Models\Billing;
use App\Models\ServiceSimcard;
use App\Models\Simcard;
use App\Services\AutomationExecutionStore;
use Cron\CronExpression;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AutomationCenterController extends Controller
{
    public function index(AutomationExecutionStore $executionStore): View
    {
        $lifecycleSchemaReady = Schema::hasColumns('simcards', ['last_activity_at', 'automatic_inactivation_exempt'])
            && Schema::hasTable('service_simcard')
            && Schema::hasTable('automation_audit_logs');
        $automaticExecutionHistory = $executionStore->recent();
        $heartbeat = collect($automaticExecutionHistory)->first(
            fn (array $execution): bool => str_contains((string) ($execution['task'] ?? ''), 'awcc:automation-heartbeat'),
        );
        $heartbeatAt = isset($heartbeat['finished_at']) ? Carbon::parse($heartbeat['finished_at']) : null;
        $schedulerObserved = $heartbeatAt !== null && $heartbeatAt->gte(now()->subMinutes(2));
        $queueExecution = collect($automaticExecutionHistory)->first(
            fn (array $execution): bool => ($execution['source'] ?? null) === 'queue_worker',
        );
        $queueExecutionAt = isset($queueExecution['finished_at']) ? Carbon::parse($queueExecution['finished_at']) : null;
        $notificationDeliveries = $lifecycleSchemaReady
            ? AutomationAuditLog::query()->where('category', 'notification_delivery')->get(['metadata'])
            : collect();

        return view('manage.automation', [
            'automationStatus' => [
                'scheduler_observed' => $schedulerObserved,
                'last_automatic_execution' => $automaticExecutionHistory[0]['finished_at'] ?? null,
                'last_heartbeat' => $heartbeat['finished_at'] ?? null,
            ],
            'scheduledTasks' => $this->scheduledTasks(),
            'productionStatistics' => $this->productionStatistics(),
            'productionConfiguration' => [
                'timezone' => (string) config('app.timezone'),
                'queue' => (string) config('queue.default'),
                'customer_reminders_enabled' => (bool) config('services.awcc.billing_email_reminders'),
            ],
            'lifecycleSchemaReady' => $lifecycleSchemaReady,
            'lifecycleConfiguration' => $this->lifecycleConfiguration(),
            'simLifecycleStatistics' => $this->simLifecycleStatistics($lifecycleSchemaReady),
            'packageLifecycleStatistics' => $this->packageLifecycleStatistics($lifecycleSchemaReady),
            'auditHistory' => $lifecycleSchemaReady
                ? AutomationAuditLog::query()->where('category', '!=', 'lifecycle_demo')->latest('occurred_at')->paginate(10, ['*'], 'audit_page')
                : null,
            'notificationStatistics' => [
                'pending' => $notificationDeliveries->where('metadata.status', 'Pending')->count(),
                'sent' => $notificationDeliveries->where('metadata.status', 'Sent')->count(),
                'failed' => $notificationDeliveries->where('metadata.status', 'Failed')->count(),
                'delivered' => $notificationDeliveries->where('metadata.status', 'Delivered')->count(),
            ],
            'queueHealth' => [
                'connection' => (string) config('queue.default'),
                'pending' => Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0,
                'failed' => Schema::hasTable('failed_jobs') ? DB::table('failed_jobs')->count() : 0,
                'worker_observed' => $queueExecutionAt !== null && $queueExecutionAt->gte(now()->subMinutes(5)),
            ],
            'automaticExecutionHistory' => $automaticExecutionHistory,
        ]);
    }

    /**
     * Read-only operational totals from the real billing table.
     *
     * @return array<string, int|float>
     */
    private function productionStatistics(): array
    {
        $today = today()->toDateString();
        $statistics = Billing::query()
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS pending', [Billing::STATUS_PENDING])
            ->selectRaw('COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS overdue', [Billing::STATUS_OVERDUE])
            ->selectRaw('COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS paid', [Billing::STATUS_PAID])
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status IN (?, ?) AND DATE(due_date) = ? THEN 1 ELSE 0 END), 0) AS due_today',
                [Billing::STATUS_PENDING, Billing::STATUS_OVERDUE, $today],
            )
            ->selectRaw('COALESCE(SUM(CASE WHEN notified_at IS NOT NULL THEN 1 ELSE 0 END), 0) AS customer_notified')
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status = ? THEN amount ELSE 0 END), 0) AS overdue_amount',
                [Billing::STATUS_OVERDUE],
            )
            ->firstOrFail();

        return [
            'total' => (int) $statistics->total,
            'pending' => (int) $statistics->pending,
            'overdue' => (int) $statistics->overdue,
            'paid' => (int) $statistics->paid,
            'due_today' => (int) $statistics->due_today,
            'customer_notified' => (int) $statistics->customer_notified,
            'overdue_amount' => (float) $statistics->overdue_amount,
        ];
    }

    /** @return array<string, int> */
    private function simLifecycleStatistics(bool $schemaReady): array
    {
        if (! $schemaReady) {
            return ['total' => 0, 'verified' => 0, 'warning_eligible' => 0, 'dormant_eligible' => 0, 'exempt' => 0];
        }

        $base = Simcard::query()
            ->where('status', Simcard::STATUS_ACTIVE)
            ->where('automatic_inactivation_exempt', false)
            ->whereNotNull('last_activity_at')
            ->whereNotNull('last_activity_verified_at');

        return [
            'total' => Simcard::query()->count(),
            'verified' => Simcard::query()->whereNotNull('last_activity_verified_at')->count(),
            'warning_eligible' => (clone $base)
                ->whereNull('inactivity_warning_sent_at')
                ->where('last_activity_at', '<=', now()->subDays((int) config('awcc_lifecycle.sim.warning_days', 75)))
                ->count(),
            'dormant_eligible' => (clone $base)
                ->whereNull('dormant_candidate_at')
                ->where('last_activity_at', '<=', now()->subDays((int) config('awcc_lifecycle.sim.dormant_days', 90)))
                ->count(),
            'exempt' => Simcard::query()->where('automatic_inactivation_exempt', true)->count(),
        ];
    }

    /** @return array<string, int> */
    private function packageLifecycleStatistics(bool $schemaReady): array
    {
        if (! $schemaReady) {
            return ['total' => 0, 'active' => 0, 'expiring' => 0, 'expired' => 0, 'renewal_attention' => 0];
        }

        return [
            'total' => ServiceSimcard::query()->count(),
            'active' => ServiceSimcard::query()->where('status', ServiceSimcard::STATUS_ACTIVE)->count(),
            'expiring' => ServiceSimcard::query()
                ->where('status', ServiceSimcard::STATUS_ACTIVE)
                ->whereDate('expires_at', now(config('app.timezone'))->addDays((int) config('awcc_lifecycle.packages.warning_days', 3))->toDateString())
                ->count(),
            'expired' => ServiceSimcard::query()->where('status', ServiceSimcard::STATUS_EXPIRED)->count(),
            'renewal_attention' => ServiceSimcard::query()->whereIn('status', [
                ServiceSimcard::STATUS_RENEWAL_PENDING,
                ServiceSimcard::STATUS_RENEWAL_FAILED,
            ])->count(),
        ];
    }

    /** @return array<string, mixed> */
    private function lifecycleConfiguration(): array
    {
        return [
            'mode' => (string) config('awcc_lifecycle.mode', 'simulation'),
            'warning_days' => (int) config('awcc_lifecycle.sim.warning_days', 75),
            'dormant_days' => (int) config('awcc_lifecycle.sim.dormant_days', 90),
            'grace_days' => (int) config('awcc_lifecycle.sim.grace_days', 30),
            'activity_import_enabled' => (bool) config('awcc_lifecycle.sim.activity_import_enabled', false),
            'sim_warnings_enabled' => (bool) config('awcc_lifecycle.sim.warnings_enabled', false),
            'sim_dormant_enabled' => (bool) config('awcc_lifecycle.sim.dormant_detection_enabled', false),
            'automatic_inactivation_enabled' => (bool) config('awcc_lifecycle.sim.automatic_inactivation_enabled', false),
            'package_warning_enabled' => (bool) config('awcc_lifecycle.packages.expiration_warnings_enabled', false),
            'package_expiration_enabled' => (bool) config('awcc_lifecycle.packages.expiration_processing_enabled', false),
            'package_auto_renewal_enabled' => (bool) config('awcc_lifecycle.packages.automatic_renewal_enabled', false),
            'email_enabled' => (bool) config('awcc_lifecycle.delivery.email_enabled', false),
            'sms_enabled' => (bool) config('awcc_lifecycle.delivery.sms_enabled', false),
        ];
    }

    /** @return array<int, array{name: string, time: string, purpose: string, cron: string, next_run_at: string}> */
    private function scheduledTasks(): array
    {
        $tasks = [
            [
                'name' => 'awcc:automation-heartbeat',
                'time' => 'Every minute',
                'cron' => '* * * * *',
                'purpose' => 'Write a non-destructive scheduler heartbeat with a zero processed count.',
            ],
            [
                'name' => 'awcc:billing-update-overdue-statuses',
                'time' => '00:05',
                'cron' => '5 0 * * *',
                'purpose' => 'Mark pending bills with past due dates as overdue.',
            ],
            [
                'name' => 'awcc:notify-due-bills',
                'time' => '08:00',
                'cron' => '0 8 * * *',
                'purpose' => 'Check eligible due bills for configured customer reminders.',
            ],
            [
                'name' => 'awcc:notify-overdue-admins',
                'time' => '08:00',
                'cron' => '0 8 * * *',
                'purpose' => 'Queue deduplicated in-app reminders for overdue bills.',
            ],
            [
                'name' => 'awcc:daily-billing-report',
                'time' => '23:55',
                'cron' => '55 23 * * *',
                'purpose' => 'Generate the scheduled daily billing report.',
            ],
            [
                'name' => 'awcc:sim-activity-validate',
                'time' => '01:00',
                'cron' => '0 1 * * *',
                'purpose' => 'Validate activity from an explicitly authorized telecom source.',
            ],
            [
                'name' => 'awcc:sim-inactivity-warnings',
                'time' => '01:15',
                'cron' => '15 1 * * *',
                'purpose' => 'Evaluate the configurable 75-day inactivity warning policy.',
            ],
            [
                'name' => 'awcc:sim-dormant-candidates',
                'time' => '01:30',
                'cron' => '30 1 * * *',
                'purpose' => 'Record 90-day dormant candidates without deactivating SIMs.',
            ],
            [
                'name' => 'awcc:package-expiration-reminders',
                'time' => '02:00',
                'cron' => '0 2 * * *',
                'purpose' => 'Queue exact three-calendar-day package reminders for eligible linked customers.',
            ],
            [
                'name' => 'awcc:package-expire',
                'time' => '02:15',
                'cron' => '15 2 * * *',
                'purpose' => 'Process expiry without balance deductions or paid renewal claims.',
            ],
            [
                'name' => 'awcc:lifecycle-audit-report',
                'time' => '23:40',
                'cron' => '40 23 * * *',
                'purpose' => 'Generate a daily lifecycle audit CSV for administrators.',
            ],
        ];

        $timezone = (string) config('app.timezone', 'Asia/Kabul');

        return array_map(function (array $task) use ($timezone): array {
            $task['next_run_at'] = Carbon::instance(
                (new CronExpression($task['cron']))->getNextRunDate(now($timezone), 0, false, $timezone),
            )->timezone($timezone)->format('Y-m-d H:i:s T');

            return $task;
        }, $tasks);
    }
}
