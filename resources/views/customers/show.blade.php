@extends('layouts.management')

@section('title', __('ui.customer_details').' | AWCC')
@section('page_heading', __('ui.customer_details'))
@section('topbar_title', __('ui.customers'))
@section('page_description', __('ui.customer_details_description'))

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('customers.index') }}">{{ __('ui.customers') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ __('ui.details') }}</span>
@endsection

@section('content')
    <section class="admin-panel" aria-labelledby="customer-profile-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="customer-profile-heading">{{ __('ui.profile_information') }}</h2>
                <p>{{ __('ui.customer_record_number', ['id' => $customer['id']]) }}</p>
            </div>
            <a class="admin-button admin-button-edit" href="{{ route('customers.edit', $customer['id']) }}">{{ __('ui.edit_customer') }}</a>
        </div>
        <dl class="admin-detail-grid">
            <div class="admin-detail-card"><dt>{{ __('ui.customer_id') }}</dt><dd>{{ $customer['id'] }}</dd></div>
            <div class="admin-detail-card"><dt>{{ __('ui.full_name') }}</dt><dd>{{ $customer['name'] }}</dd></div>
            <div class="admin-detail-card"><dt>{{ __('ui.phone_number') }}</dt><dd dir="ltr">{{ $customer['phone'] }}</dd></div>
            <div class="admin-detail-card"><dt>{{ __('ui.email_address') }}</dt><dd dir="ltr">{{ $customer['email'] }}</dd></div>
            <div class="admin-detail-card"><dt>{{ __('ui.linked_account') }}</dt><dd dir="ltr">{{ $customer->user?->email ?? __('ui.no_awcc_account') }}</dd></div>
        </dl>
    </section>

    <div class="admin-related-grid">
        <section class="admin-panel" aria-labelledby="customer-simcards-heading">
            <div class="admin-panel-heading"><div><h2 id="customer-simcards-heading">{{ __('ui.sim_cards_label') }}</h2><p>{{ $customer->simcards->count() }} {{ __('ui.linked_records') }}</p></div></div>
            @forelse ($customer->simcards as $simcard)
                <div class="admin-related-row">
                    <span><strong>{{ $simcard->number }}</strong><small>{{ $simcard->type }}</small></span>
                    <span class="admin-status-badge {{ $simcard->status === 'Active' ? 'admin-status-active' : 'admin-status-inactive' }}">{{ __('ui.status_'.strtolower($simcard->status)) }}</span>
                </div>
            @empty
                <p class="admin-empty-inline">{{ __('ui.no_simcards_linked') }}</p>
            @endforelse
        </section>

        <section class="admin-panel" aria-labelledby="customer-billings-heading">
            <div class="admin-panel-heading"><div><h2 id="customer-billings-heading">{{ __('ui.billing_records') }}</h2><p>{{ $customer->billings->count() }} {{ __('ui.linked_records') }}</p></div></div>
            @forelse ($customer->billings as $bill)
                <div class="admin-related-row">
                    <span><strong>{{ number_format((float) $bill->amount, 2) }} AFN</strong><small>{{ __('ui.billing_record_number', ['id' => $bill->id]) }}</small></span>
                    <span class="admin-status-badge admin-status-{{ strtolower($bill->status) }}">{{ __('ui.'.strtolower($bill->status)) }}</span>
                </div>
            @empty
                <p class="admin-empty-inline">{{ __('ui.no_billing_records_linked') }}</p>
            @endforelse
        </section>

        <section class="admin-panel" aria-labelledby="customer-services-heading">
            <div class="admin-panel-heading"><div><h2 id="customer-services-heading">{{ __('ui.subscribed_services') }}</h2><p>{{ $customer->services->count() }} {{ __('ui.linked_records') }}</p></div></div>
            @forelse ($customer->services as $service)
                <div class="admin-related-row"><span><strong>{{ $service->name }}</strong></span></div>
            @empty
                <p class="admin-empty-inline">{{ __('ui.no_services_subscribed') }}</p>
            @endforelse
        </section>
    </div>

    <div class="admin-form-actions admin-detail-actions">
        <a class="admin-button admin-button-cancel" href="{{ route('customers.index') }}">{{ __('ui.back_to_customers') }}</a>
    </div>
@endsection
