<header class="main-header">
    <div class="container header-container">
        <a href="{{ url('/index') }}" class="logo" aria-label="{{ __('ui.awcc_home') }}">
            <span class="logo-icon" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none">
                    <path d="M5 22a15.6 15.6 0 0 1 22 0M9.5 17.5a9.2 9.2 0 0 1 13 0M14 13a2.8 2.8 0 0 1 4 0M16 23v.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="logo-copy">
                <strong>AWCC</strong>
                <small>Afghan Wireless</small>
            </span>
        </a>

        <button type="button"
                class="mobile-menu-toggle"
                aria-label="{{ __('ui.toggle_navigation') }}"
                aria-controls="public-navigation"
                aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="main-nav" id="public-navigation" aria-label="{{ __('ui.public_navigation') }}">
            <ul class="nav-links">
                <li><a href="{{ url('/index') }}">{{ __('ui.home') }}</a></li>
                <li><a href="{{ url('/features') }}">{{ __('ui.features') }}</a></li>
                <li><a href="{{ url('/customers') }}">{{ __('ui.customers') }}</a></li>
                <li><a href="{{ url('/simcards') }}">{{ __('ui.sim_cards') }}</a></li>
                <li><a href="{{ url('/billing') }}">{{ __('ui.billing') }}</a></li>
                <li><a href="{{ url('/contact') }}">{{ __('ui.contact') }}</a></li>
            </ul>

            <div class="nav-buttons">
                @auth
                    <a href="{{ route('profile.show') }}" class="btn btn-secondary">{{ __('ui.profile') }}</a>
                    @if (in_array(auth()->user()->role, ['Admin', 'Employee'], true))
                        <a href="{{ route('manage.dashboard') }}" class="btn btn-secondary">{{ __('ui.dashboard') }}</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-highlight">{{ __('ui.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('manage.login') }}" class="btn btn-secondary">{{ __('ui.staff_login') }}</a>
                    <a href="{{ route('login') }}" class="btn btn-secondary">{{ __('ui.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-highlight">{{ __('ui.register') }}</a>
                @endauth
                @include('partials.language-switcher', ['id' => 'public-language-switcher'])
            </div>
        </nav>
    </div>
</header>
