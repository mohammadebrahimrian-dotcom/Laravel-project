@extends('layouts.management')

@section('title', __('ui.bill_details').' | AWCC')
@section('page_heading', __('ui.bill_details'))
@section('topbar_title', __('ui.billing'))
@section('page_description', __('ui.billing_details_description'))

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('billing.index') }}">{{ __('ui.billing') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ __('ui.details') }}</span>
@endsection

@section('content')
    <section class="admin-panel" aria-labelledby="billing-details-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="billing-details-heading">{{ __('ui.billing_information') }}</h2>
                <p>{{ __('ui.billing_record_number', ['id' => $bill['id']]) }}</p>
            </div>
            <a class="admin-button admin-button-edit" href="{{ route('billing.edit', $bill['id']) }}">{{ __('ui.edit_bill') }}</a>
        </div>

        <dl class="admin-detail-grid">
            <div class="admin-detail-card"><dt>{{ __('ui.bill_id') }}</dt><dd>#{{ $bill['id'] }}</dd></div>
            <div class="admin-detail-card"><dt>{{ __('ui.customer') }}</dt><dd>{{ $bill['customer_name'] }}</dd></div>
            <div class="admin-detail-card"><dt>{{ __('ui.amount') }}</dt><dd class="admin-currency-value">{{ number_format((float) $bill['amount'], 2) }} AFN</dd></div>
            <div class="admin-detail-card">
                <dt>{{ __('ui.payment_status') }}</dt>
                <dd><span class="admin-status-badge admin-status-{{ strtolower($bill['status']) }}">{{ __('ui.'.strtolower($bill['status'])) }}</span></dd>
            </div>
            <div class="admin-detail-card"><dt>{{ __('ui.due_date') }}</dt><dd dir="ltr">{{ $bill->due_date?->format('Y-m-d') ?? __('ui.not_scheduled_value') }}</dd></div>
            <div class="admin-detail-card"><dt>{{ __('ui.reminder_sent') }}</dt><dd>{{ $bill->notified_at?->format('Y-m-d H:i') ?? __('ui.no') }}</dd></div>
        </dl>
    </section>

    <div class="admin-form-actions admin-detail-actions">
        <a class="admin-button admin-button-cancel" href="{{ route('billing.index') }}">{{ __('ui.back_to_billing') }}</a>
    </div>
@endsection
