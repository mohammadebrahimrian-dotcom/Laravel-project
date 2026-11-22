@extends('layouts.management')

@section('title', __('ui.dashboard').' | AWCC Management')
@section('body_class', 'awcc-dashboard awcc-operations-dashboard')
@section('page_heading', __('ui.dashboard'))
@section('topbar_title', 'AWCC Telecom Management System')
@section('page_description', 'Telecom Operations & Automation Overview')

@section('content')
    @php
        $simTotal = max(array_sum($simStatus), 1);
        $simActiveEnd = $simStatus['active'] * 100 / $simTotal;
        $simWarningEnd = $simActiveEnd + ($simStatus['warning'] * 100 / $simTotal);
        $simDormantEnd = $simWarningEnd + ($simStatus['dormant'] * 100 / $simTotal);
    @endphp

    <section class="ops-welcome dashboard-welcome" aria-labelledby="dashboard-welcome-heading">
        <div>
            <h2 id="dashboard-welcome-heading">Welcome, {{ auth()->user()->name }} <span aria-hidden="true">👋</span></h2>
            <p>Telecom Operations &amp; Automation Overview</p>
        </div>
        <div class="ops-welcome-meta">
            <span><x-icon name="calendar" /> {{ now()->translatedFormat('l, M j, Y') }}</span>
            <time datetime="{{ now()->toIso8601String() }}"><x-icon name="clock" /> {{ now()->format('g:i A') }} ({{ config('app.timezone') }})</time>
            <form class="dashboard-filters" method="GET" action="{{ route('manage.dashboard') }}">
                <label class="sr-only" for="dashboard-period">{{ __('ui.filter_period') }}</label>
                <select id="dashboard-period" name="period" onchange="this.form.submit()">
                    @foreach ([3, 6, 12] as $months)
                        <option value="{{ $months }}" @selected($periodMonths === $months)>{{ __('ui.last_n_months', ['count' => $months]) }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </section>

    <section class="ops-kpi-grid dashboard-kpi-grid" aria-label="Telecom overview">
        <article class="ops-kpi-card is-blue">
            <span class="ops-kpi-icon"><x-icon name="users" /></span>
            <div><p>Customers</p><strong>{{ number_format($statistics['customers']) }}</strong><small>Registered customer records</small></div>
        </article>
        <article class="ops-kpi-card is-green">
            <span class="ops-kpi-icon"><x-icon name="sim-card" /></span>
            <div><p>SIM Cards</p><strong>{{ number_format($statistics['simcards']) }}</strong><small>{{ number_format($statistics['active_simcards']) }} active · {{ number_format($simStatus['inactive']) }} inactive</small></div>
        </article>
        <article class="ops-kpi-card is-orange">
            <span class="ops-kpi-icon"><x-icon name="package" /></span>
            <div><p>Services</p><strong>{{ number_format($statistics['services']) }}</strong><small>Available service records</small></div>
        </article>
        <article class="ops-kpi-card is-purple">
            <span class="ops-kpi-icon"><x-icon name="receipt" /></span>
            <div><p>Total Bills</p><strong>{{ number_format($statistics['total_bills']) }}</strong><small>{{ number_format($statistics['paid_bills']) }} Paid · {{ number_format($statistics['overdue_bills']) }} Overdue Bills</small></div>
        </article>
        <article class="ops-kpi-card is-sky">
            <span class="ops-kpi-icon"><x-icon name="layers" /></span>
            <div><p>Active Packages</p><strong>{{ number_format($packageStatistics['active']) }}</strong><small>{{ number_format($packageStatistics['expiring_three_days']) }} expiring in 3 days</small></div>
        </article>
        <article class="ops-kpi-card is-red">
            <span class="ops-kpi-icon"><x-icon name="bell" /></span>
            <div><p>Pending Notifications</p><strong>{{ number_format($notificationStatistics['total']) }}</strong><small>{{ number_format($notificationStatistics['package']) }} package · {{ number_format($notificationStatistics['billing']) }} billing</small></div>
        </article>
    </section>

    <section class="ops-primary-grid" aria-label="Primary analytics">
        <article class="ops-panel ops-revenue-panel dashboard-chart-card dashboard-chart-card-revenue">
            <header class="ops-panel-heading dashboard-chart-heading">
                <div><span class="ops-heading-icon"><x-icon name="chart-column" /></span><h2 id="monthly-revenue-heading">Monthly Revenue</h2></div>
                <span>{{ __('ui.last_n_months', ['count' => $periodMonths]) }}</span>
            </header>
            <div class="dashboard-chart-plot" data-dashboard-chart="monthly_revenue">
                <p class="dashboard-chart-loading" data-chart-loading @if (collect($chartData['monthly_revenue'])->sum('value') <= 0) hidden @endif aria-live="polite">{{ __('ui.preparing_chart') }}</p>
                <p class="dashboard-chart-empty" data-chart-empty @if (collect($chartData['monthly_revenue'])->sum('value') > 0) hidden @endif>{{ __('ui.no_paid_revenue_in_period') }}</p>
                <p class="dashboard-chart-error" data-chart-error hidden role="alert">{{ __('ui.chart_unavailable') }}</p>
                <svg role="group" aria-labelledby="monthly-revenue-heading" viewBox="0 0 720 300"></svg>
                <div class="dashboard-chart-tooltip" role="status" hidden></div>
            </div>
            <span class="ops-chart-caption"><i></i> Revenue (AFN) · <strong>Total Revenue: {{ number_format($statistics['revenue'], 2) }} AFN</strong></span>
            <p class="sr-only">{{ __('ui.paid_amount_creation_month') }}</p>
        </article>

        <article class="ops-panel ops-billing-panel dashboard-chart-card dashboard-chart-card-status">
            <header class="ops-panel-heading"><div><span class="ops-heading-icon"><x-icon name="receipt" /></span><h2 id="billing-status-heading">Billing Status</h2></div></header>
            <div class="dashboard-status-chart">
                <div class="dashboard-chart-plot dashboard-doughnut-plot" data-dashboard-chart="billing_statuses">
                    <p class="dashboard-chart-loading" data-chart-loading @if (collect($chartData['billing_statuses'])->sum('value') <= 0) hidden @endif>{{ __('ui.preparing_chart') }}</p>
                    <p class="dashboard-chart-empty" data-chart-empty @if (collect($chartData['billing_statuses'])->sum('value') > 0) hidden @endif>{{ __('ui.no_billing_records_available') }}</p>
                    <p class="dashboard-chart-error" data-chart-error hidden>{{ __('ui.chart_unavailable') }}</p>
                    <svg role="group" aria-labelledby="billing-status-heading" viewBox="0 0 240 240"></svg>
                    <div class="dashboard-chart-tooltip" role="status" hidden></div>
                </div>
                <ul class="dashboard-status-legend">
                    @foreach ($chartData['billing_statuses'] as $status)
                        <li class="dashboard-status-{{ strtolower($status['key']) }}"><span class="dashboard-status-label">{{ $status['label'] }}</span><strong>{{ number_format($status['value']) }}</strong><span>{{ number_format($status['percentage'], 1) }}%</span></li>
                    @endforeach
                </ul>
            </div>
        </article>

        <article class="ops-panel ops-automation-panel">
            <header class="ops-panel-heading"><div><span class="ops-heading-icon"><x-icon name="settings" /></span><h2>Automation Status</h2></div></header>
            <div class="ops-automation-list">
                @foreach ($automationStatuses as $automation)
                    <div class="ops-automation-row">
                        <span class="ops-row-icon"><x-icon :name="$automation['icon']" /></span>
                        <strong>{{ $automation['label'] }}</strong>
                        <span class="ops-status-pill is-{{ $automation['tone'] }}">{{ $automation['status'] }}</span>
                        <small>Next: {{ $automation['next']->format('M j, H:i') }}</small>
                    </div>
                @endforeach
            </div>
        </article>
    </section>

    <section class="ops-secondary-grid" aria-label="Lifecycle and activity overview">
        <article class="ops-panel ops-sim-panel">
            <header class="ops-panel-heading"><div><span class="ops-heading-icon"><x-icon name="sim-card" /></span><h2>SIM Status Distribution</h2></div></header>
            <div class="ops-sim-layout">
                <div class="ops-css-doughnut" style="--active-end: {{ $simActiveEnd }}%; --warning-end: {{ $simWarningEnd }}%; --dormant-end: {{ $simDormantEnd }}%;"><span><strong>{{ number_format(array_sum($simStatus)) }}</strong>SIMs</span></div>
                <ul class="ops-legend-list">
                    @foreach (['active' => 'Active', 'warning' => 'Warning', 'dormant' => 'Dormant', 'inactive' => 'Inactive'] as $key => $label)
                        <li class="is-{{ $key }}"><span>{{ $label }}</span><strong>{{ number_format($simStatus[$key]) }} ({{ number_format($simStatus[$key] * 100 / $simTotal, 1) }}%)</strong></li>
                    @endforeach
                </ul>
            </div>
        </article>

        <article class="ops-panel ops-package-panel">
            <header class="ops-panel-heading"><div><span class="ops-heading-icon"><x-icon name="layers" /></span><h2>Package Overview</h2></div></header>
            <ul class="ops-metric-list">
                <li class="is-active"><span>Active Packages</span><strong>{{ number_format($packageStatistics['active']) }}</strong></li>
                <li class="is-warning"><span>Expiring in 3 Days</span><strong>{{ number_format($packageStatistics['expiring_three_days']) }}</strong></li>
                <li class="is-orange"><span>Expiring in 7 Days</span><strong>{{ number_format($packageStatistics['expiring_seven_days']) }}</strong></li>
                <li class="is-danger"><span>Expired Packages</span><strong>{{ number_format($packageStatistics['expired']) }}</strong></li>
            </ul>
        </article>

        <article class="ops-panel ops-activity-panel">
            <header class="ops-panel-heading"><div><span class="ops-heading-icon"><x-icon name="clock" /></span><h2>Recent Activities</h2></div><a href="{{ route('manage.automation.index') }}#audit-history-heading">View All</a></header>
            <div class="ops-activity-list">
                @forelse ($recentActivities as $activity)
                    <div class="ops-activity-row is-{{ $activity['tone'] }}"><span><x-icon name="activity" /></span><p><strong>{{ $activity['label'] }}</strong><small>{{ $activity['detail'] }}</small></p><time datetime="{{ $activity['occurred_at']->toIso8601String() }}">{{ $activity['occurred_at']->format('g:i A') }}</time></div>
                @empty
                    <p class="admin-empty-inline">No automatic activity has been recorded yet.</p>
                @endforelse
            </div>
        </article>
    </section>

    <section class="ops-bottom-grid" aria-label="Recent bills and quick actions">
        <article class="ops-panel ops-recent-bills">
            <header class="ops-panel-heading"><div><span class="ops-heading-icon"><x-icon name="receipt" /></span><h2>Recent Billings <span class="sr-only">Recent Bills</span></h2></div><a href="{{ route('billing.index') }}">View All</a></header>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Invoice #</th><th>Customer</th><th>SIM Number</th><th>Amount (AFN)</th><th>Status</th><th>Due Date</th></tr></thead>
                    <tbody>
                        @forelse ($recentBills as $bill)
                            <tr><td>INV-{{ str_pad((string) $bill->id, 4, '0', STR_PAD_LEFT) }}</td><td>{{ $bill->customer_name }}</td><td>{{ $bill->customer?->simcards?->first()?->number ?? '—' }}</td><td>{{ number_format((float) $bill->amount, 2) }}</td><td><span class="admin-status-badge admin-status-{{ strtolower($bill->status) }}">{{ $bill->status }}</span></td><td>{{ $bill->due_date?->format('M d, Y') ?? '—' }}</td></tr>
                        @empty
                            <tr><td class="admin-table-empty" colspan="6">No billing records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <aside class="ops-panel ops-quick-actions">
            <header class="ops-panel-heading"><div><span class="ops-heading-icon"><x-icon name="activity" /></span><h2>Quick Actions</h2></div></header>
            <nav aria-label="Quick Actions">
                <a href="{{ route('customers.create') }}"><span><x-icon name="users" /></span>Add Customer</a>
                <a href="{{ route('simcards.create') }}"><span><x-icon name="sim-card" /></span>Register SIM</a>
                <a href="{{ route('simcards.index') }}"><span><x-icon name="package" /></span>Activate Package</a>
                <a href="{{ route('billing.create') }}"><span><x-icon name="receipt" /></span>Create Billing</a>
                <a href="{{ route('manage.reports') }}"><span><x-icon name="chart-column" /></span>Open Reports <span class="sr-only">Billing reports</span></a>
            </nav>
            <a class="sr-only" href="{{ route('features.index') }}">Features</a>
        </aside>
    </section>

    @if (auth()->user()->isAdmin())
        <details class="ops-panel ops-billing-notifications" @if ($adminBillingNotifications->isNotEmpty()) open @endif>
            <summary id="overdue-billing-notifications-heading">{{ __('ui.overdue_notifications') }}</summary>
            <div class="ops-notification-list">
                @forelse ($adminBillingNotifications as $notification)
                    <article>
                        <strong>{{ $notification->data['customer_name'] ?? 'Customer' }}</strong>
                        <span>{{ number_format((float) ($notification->data['amount'] ?? 0), 2) }} AFN · {{ __('ui.due') }} {{ $notification->data['due_date'] ?? '—' }}</span>
                        <small>{{ __('ui.reminder') }} {{ $notification->data['reminder_date'] ?? '—' }}</small>
                    </article>
                @empty
                    <p class="admin-empty-inline">{{ __('ui.no_overdue_notifications') }}</p>
                @endforelse
            </div>
        </details>
    @endif

    <details class="ops-panel ops-additional-analytics">
        <summary>Additional Analytics</summary>
        <div class="ops-additional-grid">
            <article class="dashboard-chart-card"><header class="dashboard-chart-heading"><h2 id="monthly-bills-heading">Monthly Bills</h2><p>New billing records created each month</p></header><div class="dashboard-chart-plot" data-dashboard-chart="monthly_bills"><p class="dashboard-chart-loading" data-chart-loading @if (collect($chartData['monthly_bills'])->sum('value') <= 0) hidden @endif>{{ __('ui.preparing_chart') }}</p><p class="dashboard-chart-empty" data-chart-empty @if (collect($chartData['monthly_bills'])->sum('value') > 0) hidden @endif>No billing records were created in this period.</p><p class="dashboard-chart-error" data-chart-error hidden>{{ __('ui.chart_unavailable') }}</p><svg role="group" aria-labelledby="monthly-bills-heading" viewBox="0 0 720 300"></svg><div class="dashboard-chart-tooltip" role="status" hidden></div></div></article>
            <article class="dashboard-chart-card"><header class="dashboard-chart-heading"><h2 id="customer-growth-heading">Customer Growth</h2><p>New customer records created each month</p></header><div class="dashboard-chart-plot" data-dashboard-chart="customer_growth"><p class="dashboard-chart-loading" data-chart-loading @if (collect($chartData['customer_growth'])->sum('value') <= 0) hidden @endif>{{ __('ui.preparing_chart') }}</p><p class="dashboard-chart-empty" data-chart-empty @if (collect($chartData['customer_growth'])->sum('value') > 0) hidden @endif>No new customer records were created in this period.</p><p class="dashboard-chart-error" data-chart-error hidden>{{ __('ui.chart_unavailable') }}</p><svg role="group" aria-labelledby="customer-growth-heading" viewBox="0 0 720 300"></svg><div class="dashboard-chart-tooltip" role="status" hidden></div></div></article>
            <article class="dashboard-chart-card dashboard-collection-card"><header class="dashboard-chart-heading"><h2 id="payment-collection-heading">Payment Collection Rate</h2><p>Paid bill value as a share of recorded bill value</p></header><div class="dashboard-gauge-layout"><div class="dashboard-gauge-plot dashboard-chart-plot" data-dashboard-chart="payment_collection_rate"><p class="dashboard-chart-loading" data-chart-loading @if ($chartData['payment_collection_rate']['percentage'] === null) hidden @endif>{{ __('ui.preparing_chart') }}</p><p class="dashboard-chart-empty" data-chart-empty @if ($chartData['payment_collection_rate']['percentage'] !== null) hidden @endif>No positive bill value is available to calculate a collection rate.</p><p class="dashboard-chart-error" data-chart-error hidden>{{ __('ui.chart_unavailable') }}</p><svg role="img" aria-labelledby="payment-collection-heading" viewBox="0 0 240 140"></svg><div class="dashboard-chart-tooltip" role="status" hidden></div></div><div class="dashboard-gauge-summary"><strong>{{ $chartData['payment_collection_rate']['percentage'] === null ? '—' : number_format($chartData['payment_collection_rate']['percentage'], 1).'%' }}</strong><span>of recorded value paid</span></div></div></article>
        </div>
    </details>
@endsection

@push('scripts')
    <script>window.awccDashboardChartData = {{ \Illuminate\Support\Js::from($chartData) }};</script>
    <script src="{{ asset('js/dashboard-charts.js') }}" defer></script>
@endpush
