@extends('layouts.management')

@section('title', 'Automation Center | AWCC Management')
@section('body_class', 'awcc-automation-center')
@section('page_heading', 'Automation Center')
@section('topbar_title', 'Automation Center')
@section('page_description', 'Read-only monitoring for scheduled billing, SIM, package, notification, and queue workflows.')

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">Automation Center</span>
@endsection

@section('content')
    <section class="automation-production-panel" aria-labelledby="automation-status-heading">
        <div class="automation-section-heading">
            <div>
                <span class="automation-eyebrow">Production Monitoring</span>
                <h2 id="automation-status-heading">Unattended automation status</h2>
                <p>This page is read-only. Scheduled work can only be started by Laravel Scheduler and processed by the queue worker.</p>
            </div>
            <span class="automation-readonly-badge"><x-icon name="shield-check" /> No manual actions</span>
        </div>
        <div class="automation-production-grid">
            <article class="{{ $automationStatus['scheduler_observed'] ? '' : 'is-attention' }}"><span>Laravel Scheduler</span><strong>{{ $automationStatus['scheduler_observed'] ? 'Recently observed' : 'Not observed' }}</strong></article>
            <article><span>Last automatic execution</span><strong>{{ $automationStatus['last_automatic_execution'] ?? 'Never' }}</strong></article>
            <article><span>Last heartbeat</span><strong>{{ $automationStatus['last_heartbeat'] ?? 'Never' }}</strong></article>
            <article class="{{ $queueHealth['worker_observed'] ? '' : 'is-attention' }}"><span>Queue worker</span><strong>{{ $queueHealth['worker_observed'] ? 'Observed' : 'Not observed' }}</strong></article>
        </div>
    </section>

    <section class="automation-production-panel" aria-labelledby="package-lifecycle-heading">
        <div class="automation-section-heading">
            <div>
                <span class="automation-eyebrow">Package Lifecycle</span>
                <h2 id="package-lifecycle-heading">Expiration and customer reminders</h2>
                <p>Eligible customers receive one in-app reminder exactly three Kabul calendar days before expiration. A renewed expiration creates a new deduplicated reminder cycle.</p>
            </div>
            <span class="automation-readonly-badge"><x-icon name="package" /> {{ $lifecycleConfiguration['package_warning_enabled'] ? 'Warnings enabled' : 'Warnings disabled' }}</span>
        </div>
        <div class="automation-production-grid">
            <article><span>Total subscriptions</span><strong>{{ number_format($packageLifecycleStatistics['total']) }}</strong></article>
            <article><span>Active packages</span><strong>{{ number_format($packageLifecycleStatistics['active']) }}</strong></article>
            <article><span>Reminders due in 3 days</span><strong>{{ number_format($packageLifecycleStatistics['expiring']) }}</strong></article>
            <article class="is-attention"><span>Expired</span><strong>{{ number_format($packageLifecycleStatistics['expired']) }}</strong></article>
            <article><span>Notification pending</span><strong>{{ number_format($notificationStatistics['pending']) }}</strong></article>
            <article><span>Notification sent</span><strong>{{ number_format($notificationStatistics['sent']) }}</strong></article>
            <article class="{{ $notificationStatistics['failed'] > 0 ? 'is-attention' : '' }}"><span>Notification failed</span><strong>{{ number_format($notificationStatistics['failed']) }}</strong></article>
            <article><span>In-app delivered</span><strong>{{ number_format($notificationStatistics['delivered']) }}</strong></article>
            <article><span>Expiration processing</span><strong>{{ $lifecycleConfiguration['package_expiration_enabled'] ? 'Enabled' : 'Disabled' }}</strong></article>
            <article><span>Paid auto-renewal</span><strong>{{ $lifecycleConfiguration['package_auto_renewal_enabled'] ? 'Enabled' : 'Disabled' }}</strong></article>
            <article><span>Email delivery</span><strong>{{ $lifecycleConfiguration['email_enabled'] ? 'Enabled' : 'Disabled' }}</strong></article>
            <article><span>SMS delivery</span><strong>{{ $lifecycleConfiguration['sms_enabled'] ? 'Enabled' : 'Disabled' }}</strong></article>
        </div>
    </section>

    <section class="automation-production-panel" aria-labelledby="sim-lifecycle-heading">
        <div class="automation-section-heading">
            <div>
                <span class="automation-eyebrow">SIM Lifecycle</span>
                <h2 id="sim-lifecycle-heading">Verified network activity monitoring</h2>
                <p>Only verified activity from an allowlisted source is evaluated. Database <code>updated_at</code> is never treated as telecom usage, and automatic deactivation remains disabled.</p>
            </div>
            <span class="automation-readonly-badge"><x-icon name="shield-check" /> {{ ucfirst($lifecycleConfiguration['mode']) }}</span>
        </div>
        @unless ($lifecycleSchemaReady)
            <div class="automation-alert automation-alert-error" role="status">Lifecycle schema is unavailable. No lifecycle action can run.</div>
        @endunless
        <div class="automation-production-grid">
            <article><span>Total SIM cards</span><strong>{{ number_format($simLifecycleStatistics['total']) }}</strong></article>
            <article><span>Verified activity</span><strong>{{ number_format($simLifecycleStatistics['verified']) }}</strong></article>
            <article><span>75-day warnings due</span><strong>{{ number_format($simLifecycleStatistics['warning_eligible']) }}</strong></article>
            <article class="is-attention"><span>90-day dormant candidates</span><strong>{{ number_format($simLifecycleStatistics['dormant_eligible']) }}</strong></article>
            <article><span>Protected exemptions</span><strong>{{ number_format($simLifecycleStatistics['exempt']) }}</strong></article>
            <article><span>Activity import</span><strong>{{ $lifecycleConfiguration['activity_import_enabled'] ? 'Enabled' : 'Disabled' }}</strong></article>
            <article><span>Warning processing</span><strong>{{ $lifecycleConfiguration['sim_warnings_enabled'] ? 'Enabled' : 'Disabled' }}</strong></article>
            <article><span>Dormant detection</span><strong>{{ $lifecycleConfiguration['sim_dormant_enabled'] ? 'Enabled' : 'Disabled' }}</strong></article>
            <article><span>Automatic inactivation</span><strong>{{ $lifecycleConfiguration['automatic_inactivation_enabled'] ? 'Enabled' : 'Disabled' }}</strong></article>
        </div>
    </section>

    <section class="automation-production-panel" aria-labelledby="billing-automation-heading">
        <div class="automation-section-heading">
            <div>
                <span class="automation-eyebrow">Billing Automation</span>
                <h2 id="billing-automation-heading">Overdue detection and Admin escalation</h2>
                <p>Existing schedules detect overdue records, deduplicate daily Admin notifications, and generate the daily operational report.</p>
            </div>
            <span class="automation-readonly-badge"><x-icon name="shield-check" /> Production read only</span>
        </div>
        <div class="automation-production-grid">
            <article><span>Total bills</span><strong>{{ number_format($productionStatistics['total']) }}</strong></article>
            <article><span>Pending</span><strong>{{ number_format($productionStatistics['pending']) }}</strong></article>
            <article class="is-attention"><span>Overdue</span><strong>{{ number_format($productionStatistics['overdue']) }}</strong></article>
            <article><span>Paid</span><strong>{{ number_format($productionStatistics['paid']) }}</strong></article>
            <article><span>Due today</span><strong>{{ number_format($productionStatistics['due_today']) }}</strong></article>
            <article><span>Customer reminders recorded</span><strong>{{ number_format($productionStatistics['customer_notified']) }}</strong></article>
            <article class="is-wide is-attention"><span>Outstanding overdue value</span><strong>{{ number_format($productionStatistics['overdue_amount'], 2) }} AFN</strong></article>
        </div>
    </section>

    <section class="automation-production-panel" aria-labelledby="queue-health-heading">
        <div class="automation-section-heading">
            <div><span class="automation-eyebrow">Queue Health</span><h2 id="queue-health-heading">Background job backlog</h2><p>The worker is intentionally not started from this page. Pending jobs require an approved supervised worker.</p></div>
        </div>
        <div class="automation-production-grid">
            <article><span>Connection</span><strong>{{ $queueHealth['connection'] }}</strong></article>
            <article class="{{ $queueHealth['pending'] > 0 ? 'is-attention' : '' }}"><span>Pending jobs</span><strong>{{ number_format($queueHealth['pending']) }}</strong></article>
            <article class="{{ $queueHealth['failed'] > 0 ? 'is-attention' : '' }}"><span>Failed jobs</span><strong>{{ number_format($queueHealth['failed']) }}</strong></article>
        </div>
    </section>

    <section class="automation-records-panel" aria-labelledby="automatic-execution-history-heading">
        <div class="automation-section-heading"><div><span class="automation-eyebrow">Execution History</span><h2 id="automatic-execution-history-heading">Automatic scheduler executions</h2><p>Only Laravel Scheduler executions appear here. There are no web controls for starting automation.</p></div></div>
        <div class="admin-table-wrap">
            <table class="admin-table automation-records-table">
                <thead><tr><th>Task</th><th>Started</th><th>Finished</th><th>Status</th><th>Processed</th><th>Runtime</th></tr></thead>
                <tbody>
                    @forelse ($automaticExecutionHistory as $execution)
                        <tr><td><code>{{ $execution['task'] ?? 'Unknown' }}</code></td><td>{{ $execution['started_at'] ?? '—' }}</td><td>{{ $execution['finished_at'] ?? '—' }}</td><td><span class="admin-status {{ ($execution['status'] ?? '') === 'success' ? 'is-active' : 'is-inactive' }}">{{ ucfirst($execution['status'] ?? 'unknown') }}</span></td><td>{{ $execution['processed_count'] ?? '—' }}</td><td>{{ number_format((float) ($execution['runtime_seconds'] ?? 0), 2) }}s</td></tr>
                    @empty
                        <tr><td colspan="6" class="admin-table-empty">No automatic execution has been recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="automation-schedule-panel" aria-labelledby="automation-schedule-heading">
        <div class="automation-section-heading"><div><h2 id="automation-schedule-heading">Scheduled workflow calendar</h2><p>Configured times and calculated next executions in {{ $productionConfiguration['timezone'] }}.</p></div><span class="automation-readonly-badge"><x-icon name="clock" /> Read only</span></div>
        <div class="automation-task-grid">
            @foreach ($scheduledTasks as $task)
                <article class="automation-task-card"><span class="automation-task-time">{{ $task['time'] }}</span><span class="automation-task-icon"><x-icon name="clock" /></span><h3>{{ $task['name'] }}</h3><p>{{ $task['purpose'] }}</p><small>Next: {{ $task['next_run_at'] }}</small></article>
            @endforeach
        </div>
    </section>

    <section class="automation-records-panel" aria-labelledby="audit-history-heading">
        <div class="automation-section-heading"><div><span class="automation-eyebrow">Audit History</span><h2 id="audit-history-heading">Production lifecycle and delivery events</h2><p>Historical university simulations remain in the database but are excluded from this production view.</p></div></div>
        @if ($auditHistory)
            <div class="admin-table-wrap" role="region" aria-label="Production automation audit history" tabindex="0">
                <table class="admin-table automation-records-table">
                    <thead><tr><th>ID</th><th>Category</th><th>Event</th><th>Mode</th><th>Source</th><th>Occurred At</th></tr></thead>
                    <tbody>
                        @forelse ($auditHistory as $audit)
                            <tr><td>#{{ $audit->id }}</td><td>{{ $audit->category }}</td><td>{{ $audit->event_type }}</td><td>{{ ucfirst($audit->mode) }}</td><td>{{ $audit->source }}</td><td>{{ $audit->occurred_at?->format('Y-m-d H:i:s') ?? '—' }}</td></tr>
                        @empty
                            <tr><td colspan="6" class="admin-table-empty">No production lifecycle events have been recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($auditHistory->hasPages())<div class="admin-table-pagination">{{ $auditHistory->links() }}</div>@endif
        @else
            <p class="admin-empty-inline">Automation audit history is unavailable.</p>
        @endif
    </section>
@endsection
