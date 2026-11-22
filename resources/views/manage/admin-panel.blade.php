@extends('layouts.management')

@section('title', __('ui.admin_panel').' - AWCC')
@section('page_heading', __('ui.admin_panel'))
@section('topbar_title', __('ui.admin_panel'))
@section('page_description', __('ui.admin_panel_description'))

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ __('ui.admin_panel') }}</span>
@endsection

@section('content')
    <section class="admin-hub-grid" aria-label="{{ __('ui.admin_panel_navigation') }}">
        <a class="admin-hub-card" href="{{ route('users.index') }}">
            <span class="admin-hub-card-icon" aria-hidden="true">
                <x-icon name="users" />
            </span>
            <span class="admin-hub-card-copy">
                <span class="admin-hub-card-status is-available">{{ __('ui.available') }}</span>
                <strong>{{ __('ui.user_management') }}</strong>
                <span>{{ __('ui.manage_accounts_roles') }}</span>
            </span>
            <x-icon name="arrow-right" class="admin-hub-card-arrow" />
        </a>

        <article class="admin-hub-card">
            <span class="admin-hub-card-icon" aria-hidden="true">
                <x-icon name="package" />
            </span>
            <span class="admin-hub-card-copy">
                <span class="admin-hub-card-status">{{ __('ui.planned') }}</span>
                <strong>{{ __('ui.package_management') }}</strong>
                <span>{{ __('ui.planned_package_description') }}</span>
            </span>
        </article>

        <article class="admin-hub-card">
            <span class="admin-hub-card-icon" aria-hidden="true">
                <x-icon name="circle-dollar-sign" />
            </span>
            <span class="admin-hub-card-copy">
                <span class="admin-hub-card-status">{{ __('ui.planned') }}</span>
                <strong>{{ __('ui.currency_management') }}</strong>
                <span>{{ __('ui.planned_currency_description') }}</span>
            </span>
        </article>

        <article class="admin-hub-card">
            <span class="admin-hub-card-icon" aria-hidden="true">
                <x-icon name="settings" />
            </span>
            <span class="admin-hub-card-copy">
                <span class="admin-hub-card-status">{{ __('ui.planned') }}</span>
                <strong>{{ __('ui.system_settings') }}</strong>
                <span>{{ __('ui.planned_settings_description') }}</span>
            </span>
        </article>

        <article class="admin-hub-card">
            <span class="admin-hub-card-icon" aria-hidden="true">
                <x-icon name="clock" />
            </span>
            <span class="admin-hub-card-copy">
                <span class="admin-hub-card-status">{{ __('ui.planned') }}</span>
                <strong>{{ __('ui.activity_logs') }}</strong>
                <span>{{ __('ui.planned_logs_description') }}</span>
            </span>
        </article>
    </section>
@endsection
