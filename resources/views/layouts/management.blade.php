<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ps', 'fa'], true) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('ui.management'))</title>
    <link rel="stylesheet" href="{{ asset('css/management.css') }}">
    @stack('styles')
</head>
<body class="awcc-admin awcc-management-buttons @yield('body_class')" dir="{{ in_array(app()->getLocale(), ['ps', 'fa'], true) ? 'rtl' : 'ltr' }}">
<div class="management-shell" data-management-shell>
    @include('partials.management-sidebar')

    <button
        class="admin-sidebar-backdrop"
        type="button"
        tabindex="-1"
        aria-label="{{ __('ui.close_navigation') }}"
        data-sidebar-backdrop
        hidden
    ></button>

    <div class="management-main">
        @include('partials.management-topbar')

        <main class="admin-content" id="main-content">
            @include('partials.management-toasts')

            @if ($__env->hasSection('page_heading') || $__env->hasSection('page_description') || $__env->hasSection('breadcrumb'))
                <header class="admin-page-heading">
                    @hasSection('breadcrumb')
                        <nav class="admin-breadcrumb"                         aria-label="{{ __('ui.breadcrumb') }}">
                            @yield('breadcrumb')
                        </nav>
                    @endif
                    <div>
                        <h1 id="management-page-title">@yield('page_heading', __('ui.management'))</h1>
                        @hasSection('page_description')
                            <p class="admin-page-description">@yield('page_description')</p>
                        @endif
                    </div>
                </header>
            @endif

            @yield('content')
        </main>

        <footer class="admin-footer">
            <span>{{ __('ui.management') }}</span>
            <span>&copy; {{ date('Y') }}</span>
        </footer>
    </div>
</div>
<script src="{{ asset('js/management.js') }}" defer></script>
@stack('scripts')
</body>
</html>
