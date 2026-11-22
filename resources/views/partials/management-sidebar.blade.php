<aside class="admin-sidebar" id="management-sidebar" aria-label="Management sidebar">
    <a class="admin-brand" href="{{ route('manage.dashboard') }}">
        <span class="admin-brand-mark admin-brand-letter" aria-hidden="true">A</span>
        <span><strong>AWCC</strong><small>افغان بیسیم</small><em>Afghan Wireless</em></span>
    </a>

    <nav class="admin-sidebar-nav" aria-label="Primary navigation">
        <a href="{{ route('manage.dashboard') }}" class="admin-nav-link {{ request()->routeIs('manage.dashboard') ? 'is-active' : '' }}" @if (request()->routeIs('manage.dashboard')) aria-current="page" @endif data-sidebar-link><x-icon name="layout-dashboard" /><span>{{ __('ui.dashboard') }}</span></a>
        <a href="{{ route('customers.index') }}" class="admin-nav-link {{ request()->routeIs('customers.*') ? 'is-active' : '' }}" @if (request()->routeIs('customers.*')) aria-current="page" @endif data-sidebar-link><x-icon name="users" /><span>{{ __('ui.customers') }}</span></a>
        <a href="{{ route('simcards.index') }}" class="admin-nav-link {{ request()->routeIs('simcards.*') ? 'is-active' : '' }}" @if (request()->routeIs('simcards.*')) aria-current="page" @endif data-sidebar-link><x-icon name="sim-card" /><span>{{ __('ui.sim_cards') }}</span></a>
        <a href="{{ route('services.index') }}" class="admin-nav-link {{ request()->routeIs('services.*') ? 'is-active' : '' }}" @if (request()->routeIs('services.*')) aria-current="page" @endif data-sidebar-link><x-icon name="package" /><span>Services &amp; Packages</span></a>
        <a href="{{ route('billing.index') }}" class="admin-nav-link {{ request()->routeIs('billing.*') ? 'is-active' : '' }}" @if (request()->routeIs('billing.*')) aria-current="page" @endif data-sidebar-link><x-icon name="receipt" /><span>Billings</span></a>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('manage.automation.index') }}" class="admin-nav-link {{ request()->routeIs('manage.automation.*') ? 'is-active' : '' }}" @if (request()->routeIs('manage.automation.*')) aria-current="page" @endif data-sidebar-link><x-icon name="settings" /><span>Automation Center</span></a>
            <a href="{{ route('manage.dashboard') }}#overdue-billing-notifications-heading" class="admin-nav-link" data-sidebar-link><x-icon name="bell" /><span>Notifications</span>@if (auth()->user()->unreadNotifications()->count() > 0)<b class="admin-nav-badge">{{ auth()->user()->unreadNotifications()->count() }}</b>@endif</a>
        @endif

        <a href="{{ route('manage.reports') }}" class="admin-nav-link {{ request()->routeIs('manage.reports*') ? 'is-active' : '' }}" @if (request()->routeIs('manage.reports*')) aria-current="page" @endif data-sidebar-link><x-icon name="chart-column" /><span>{{ __('ui.reports') }}</span></a>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('users.index') }}" class="admin-nav-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}" @if (request()->routeIs('users.*')) aria-current="page" @endif data-sidebar-link><x-icon name="users" /><span>Users &amp; Roles</span></a>
            <a href="{{ route('manage.automation.index') }}#audit-history-heading" class="admin-nav-link" data-sidebar-link><x-icon name="file-text" /><span>Audit Logs</span></a>
            <a href="{{ route('manage.admin-panel') }}" class="admin-nav-link {{ request()->routeIs('manage.admin-panel') ? 'is-active' : '' }}" @if (request()->routeIs('manage.admin-panel')) aria-current="page" @endif data-sidebar-link><x-icon name="settings" /><span>Settings</span><span class="sr-only">Admin Panel</span></a>
        @endif

        <a href="{{ route('features.index') }}" class="admin-nav-link {{ request()->routeIs('features.*') ? 'is-active' : '' }}" @if (request()->routeIs('features.*')) aria-current="page" @endif data-sidebar-link><x-icon name="star" /><span>{{ __('ui.features') }}</span></a>
        <a href="{{ route('contact-messages.index') }}" class="admin-nav-link {{ request()->routeIs('contact-messages.*') ? 'is-active' : '' }}" @if (request()->routeIs('contact-messages.*')) aria-current="page" @endif data-sidebar-link><x-icon name="message-square" /><span>{{ __('ui.contact_messages') }}</span></a>
    </nav>

    <div class="admin-sidebar-footer-brand">
        <x-icon name="radio-tower" />
        <strong>AWCC Management</strong>
        <small>Telecom Operations System</small>
        <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer">Visit Website</a>
    </div>
</aside>
