<?php

namespace App\Http\Controllers;

use App\Models\AutomationAuditLog;
use App\Models\Billing;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceSimcard;
use App\Models\Simcard;
use App\Models\User;
use App\Services\AutomationExecutionStore;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AutomationExecutionStore $executionStore)
    {
        $periodMonths = $request->integer('period', 12);
        if (! in_array($periodMonths, [3, 6, 12], true)) {
            $periodMonths = 12;
        }

        $billingStatistics = Billing::query()
            ->selectRaw('COUNT(*) AS total_bills')
            ->selectRaw('COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS paid_bills', [Billing::STATUS_PAID])
            ->selectRaw('COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS pending_bills', [Billing::STATUS_PENDING])
            ->selectRaw('COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS overdue_bills', [Billing::STATUS_OVERDUE])
            ->selectRaw('COALESCE(SUM(CASE WHEN status = ? THEN amount ELSE 0 END), 0) AS revenue', [Billing::STATUS_PAID])
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status IN (?, ?, ?) THEN amount ELSE 0 END), 0) AS total_billed_amount',
                Billing::STATUSES,
            )
            ->first();

        $statistics = [
            'customers' => Customer::count(),
            'simcards' => Simcard::count(),
            'active_simcards' => Simcard::where('status', 'Active')->count(),
            'total_bills' => (int) $billingStatistics->total_bills,
            'paid_bills' => (int) $billingStatistics->paid_bills,
            'pending_bills' => (int) $billingStatistics->pending_bills,
            'overdue_bills' => (int) $billingStatistics->overdue_bills,
            'revenue' => (float) $billingStatistics->revenue,
            'users' => User::count(),
            'services' => Service::count(),
            'new_messages' => ContactMessage::where('status', 'New')->count(),
        ];

        $packageSchemaReady = Schema::hasTable('service_simcard');
        $auditSchemaReady = Schema::hasTable('automation_audit_logs');
        $packageStatistics = [
            'active' => $packageSchemaReady ? ServiceSimcard::query()->where('status', ServiceSimcard::STATUS_ACTIVE)->count() : 0,
            'expiring_three_days' => $packageSchemaReady ? ServiceSimcard::query()
                ->where('status', ServiceSimcard::STATUS_ACTIVE)
                ->whereDate('expires_at', now(config('app.timezone'))->addDays(3)->toDateString())
                ->count() : 0,
            'expiring_seven_days' => $packageSchemaReady ? ServiceSimcard::query()
                ->where('status', ServiceSimcard::STATUS_ACTIVE)
                ->whereBetween('expires_at', [now(), now()->addDays(7)])
                ->count() : 0,
            'expired' => $packageSchemaReady ? ServiceSimcard::query()->where('status', ServiceSimcard::STATUS_EXPIRED)->count() : 0,
        ];
        $simStatus = [
            'active' => Simcard::query()->where('status', Simcard::STATUS_ACTIVE)->count(),
            'warning' => Schema::hasColumn('simcards', 'inactivity_warning_sent_at')
                ? Simcard::query()->whereNotNull('inactivity_warning_sent_at')->whereNull('dormant_candidate_at')->count()
                : 0,
            'dormant' => Schema::hasColumn('simcards', 'dormant_candidate_at')
                ? Simcard::query()->whereNotNull('dormant_candidate_at')->count()
                : 0,
            'inactive' => Simcard::query()->where('status', Simcard::STATUS_INACTIVE)->count(),
        ];
        $totalBilledAmount = (float) $billingStatistics->total_billed_amount;
        $paidAmount = (float) $billingStatistics->revenue;
        $paymentCollectionRate = [
            'total_billed_amount' => $totalBilledAmount,
            'paid_amount' => $paidAmount,
            'percentage' => $totalBilledAmount > 0
                ? round($paidAmount * 100 / $totalBilledAmount, 1)
                : null,
        ];

        $now = now();
        $periodStart = $now->copy()->startOfMonth()->subMonths($periodMonths - 1);
        $periodEnd = $now->copy();
        $periods = collect(range($periodMonths - 1, 0))->map(function (int $monthsAgo) use ($now): array {
            $month = $now->copy()->startOfMonth()->subMonths($monthsAgo);

            return [
                'key' => $month->format('Y-m'),
                'label' => $month->translatedFormat('M'),
                'full_label' => $month->translatedFormat('F Y'),
            ];
        });
        $monthKey = $this->monthKeyExpression();

        $monthlyBillingRows = Billing::query()
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->selectRaw("{$monthKey} AS month_key")
            ->selectRaw('COUNT(*) AS bills_count')
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status = ? THEN amount ELSE 0 END), 0) AS paid_revenue',
                [Billing::STATUS_PAID],
            )
            ->groupBy('month_key')
            ->get()
            ->keyBy('month_key');

        $customerGrowthRows = Customer::query()
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->selectRaw("{$monthKey} AS month_key")
            ->selectRaw('COUNT(*) AS customers_count')
            ->groupBy('month_key')
            ->get()
            ->keyBy('month_key');

        $statusCounts = collect([
            Billing::STATUS_PAID => (int) $billingStatistics->paid_bills,
            Billing::STATUS_PENDING => (int) $billingStatistics->pending_bills,
            Billing::STATUS_OVERDUE => (int) $billingStatistics->overdue_bills,
        ]);

        $monthlyRevenue = $periods->map(fn (array $period): array => [
            ...$period,
            'value' => (float) ($monthlyBillingRows->get($period['key'])->paid_revenue ?? 0),
        ]);
        $monthlyBills = $periods->map(function (array $period) use ($monthlyBillingRows): array {
            $count = (int) ($monthlyBillingRows->get($period['key'])->bills_count ?? 0);

            return [...$period, 'value' => $count, 'total' => $count];
        });
        $customerGrowth = $periods->map(fn (array $period): array => [
            ...$period,
            'value' => (int) ($customerGrowthRows->get($period['key'])->customers_count ?? 0),
        ]);
        $statusTotal = (int) $statusCounts->sum();
        $billingStatuses = collect(Billing::STATUSES)->map(fn (string $status): array => [
            'label' => __('ui.'.strtolower($status)),
            'key' => $status,
            'value' => (int) $statusCounts->get($status, 0),
            'percentage' => $statusTotal > 0
                ? round(((int) $statusCounts->get($status, 0)) * 100 / $statusTotal, 1)
                : 0,
        ]);
        $chartData = [
            'period_months' => $periodMonths,
            'period_start' => $periodStart->toDateString(),
            'period_end' => $periodEnd->toDateString(),
            'monthly_revenue' => $monthlyRevenue->values(),
            'billing_statuses' => $billingStatuses->values(),
            'monthly_bills' => $monthlyBills->values(),
            'customer_growth' => $customerGrowth->values(),
            'payment_collection_rate' => $paymentCollectionRate,
            'chart_text' => [
                'paid_month_value' => __('ui.chart_paid_month_value'),
                'bills_count' => __('ui.chart_bills_count'),
                'period_label' => __('ui.last_n_months', ['count' => $periodMonths]),
                'monthly_bills_aria' => __('ui.chart_monthly_bills_aria'),
                'billing_status_aria' => __('ui.chart_billing_status_aria'),
                'collection_rate_aria' => __('ui.chart_collection_rate_aria'),
                'collection_rate_tooltip' => __('ui.chart_collection_rate_tooltip'),
                'percent' => __('ui.percent'),
                'new_customers' => __('ui.new_customers'),
                'customer_growth' => __('ui.customer_growth'),
                'recorded_value_paid' => __('ui.recorded_value_paid'),
            ],
        ];
        $recentBills = Billing::with('customer.simcards')->latest()->limit(5)->get();
        $adminBillingNotifications = auth()->user()->isAdmin()
            ? auth()->user()->notifications()->latest()->limit(8)->get()
            : collect();
        $packageNotificationCount = $auditSchemaReady
            ? AutomationAuditLog::query()
                ->where('category', 'notification_delivery')
                ->get(['metadata'])
                ->filter(fn (AutomationAuditLog $log): bool => in_array($log->metadata['status'] ?? null, ['Pending', 'Failed'], true))
                ->count()
            : 0;
        $notificationStatistics = [
            'billing' => auth()->user()->isAdmin() ? auth()->user()->unreadNotifications()->count() : 0,
            'package' => $packageNotificationCount,
        ];
        $notificationStatistics['total'] = $notificationStatistics['billing'] + $notificationStatistics['package'];

        $executionHistory = collect($executionStore->recent(8));
        $lastHeartbeat = $executionHistory->first(
            fn (array $record): bool => str_contains((string) ($record['task'] ?? ''), 'awcc:automation-heartbeat'),
        );
        $schedulerObserved = isset($lastHeartbeat['finished_at'])
            && Carbon::parse($lastHeartbeat['finished_at'])->gte(now()->subMinutes(2));
        $automationStatuses = [
            [
                'label' => 'Billing Automation',
                'icon' => 'calendar',
                'status' => $schedulerObserved ? 'Scheduled' : 'Awaiting Windows task',
                'tone' => $schedulerObserved ? 'success' : 'warning',
                'next' => $this->nextDailyRun('00:05'),
            ],
            [
                'label' => 'SIM Lifecycle',
                'icon' => 'sim-card',
                'status' => ucfirst((string) config('awcc_lifecycle.mode', 'simulation')),
                'tone' => 'info',
                'next' => $this->nextDailyRun('01:15'),
            ],
            [
                'label' => 'Package Expiration',
                'icon' => 'package',
                'status' => config('awcc_lifecycle.packages.expiration_processing_enabled') ? 'Enabled' : 'Disabled',
                'tone' => config('awcc_lifecycle.packages.expiration_processing_enabled') ? 'success' : 'muted',
                'next' => $this->nextDailyRun('02:15'),
            ],
            [
                'label' => 'Daily Audit Report',
                'icon' => 'receipt',
                'status' => $schedulerObserved ? 'Scheduled' : 'Registered',
                'tone' => $schedulerObserved ? 'success' : 'info',
                'next' => $this->nextDailyRun('23:40'),
            ],
        ];

        $recentActivities = $executionHistory->take(4)->map(fn (array $record): array => [
            'label' => str_replace(['awcc:', 'queue:App\\Jobs\\'], ['', ''], (string) ($record['task'] ?? 'Automation task')),
            'detail' => ($record['status'] ?? 'unknown') === 'success' ? 'completed successfully' : 'reported a failure',
            'tone' => ($record['status'] ?? null) === 'success' ? 'success' : 'warning',
            'occurred_at' => isset($record['finished_at']) ? Carbon::parse($record['finished_at']) : now(),
        ]);
        if ($auditSchemaReady && $recentActivities->count() < 4) {
            $auditActivities = AutomationAuditLog::query()
                ->where('category', '!=', 'lifecycle_demo')
                ->latest('occurred_at')
                ->limit(4 - $recentActivities->count())
                ->get()
                ->map(fn (AutomationAuditLog $log): array => [
                    'label' => str($log->event_type)->replace('_', ' ')->title()->toString(),
                    'detail' => ucfirst($log->mode).' · '.$log->source,
                    'tone' => $log->mode === 'production' ? 'success' : 'info',
                    'occurred_at' => $log->occurred_at,
                ]);
            $recentActivities = $recentActivities->concat($auditActivities);
        }

        return view('manage.dashboard', compact(
            'statistics',
            'packageStatistics',
            'simStatus',
            'notificationStatistics',
            'automationStatuses',
            'recentActivities',
            'monthlyBills',
            'chartData',
            'recentBills',
            'adminBillingNotifications',
            'periodMonths',
        ));
    }

    private function nextDailyRun(string $time): Carbon
    {
        $timezone = (string) config('app.timezone', 'Asia/Kabul');
        $candidate = now($timezone)->setTimeFromTimeString($time);

        return $candidate->isFuture() ? $candidate : $candidate->addDay();
    }

    private function monthKeyExpression(): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => "strftime('%Y-%m', created_at)",
            'mysql' => "DATE_FORMAT(created_at, '%Y-%m')",
            'pgsql' => "TO_CHAR(created_at, 'YYYY-MM')",
            default => throw new \RuntimeException('The dashboard charts do not support this database driver.'),
        };
    }
}
