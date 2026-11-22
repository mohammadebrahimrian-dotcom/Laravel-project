@extends('layouts.management')

@section('title', __('ui.edit_bill').' | AWCC')
@section('page_heading', __('ui.edit_bill'))
@section('topbar_title', __('ui.billing'))
@section('page_description', __('ui.update_bill_fields'))

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('billing.index') }}">{{ __('ui.billing') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ __('ui.edit') }}</span>
@endsection

@section('content')
    <section class="admin-form-panel" aria-labelledby="billing-form-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="billing-form-heading">{{ __('ui.billing_information') }}</h2>
                <p>{{ __('ui.update_bill_fields') }}</p>
            </div>
        </div>

        <form action="{{ route('billing.update', $bill['id']) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="admin-form-grid">
                <div class="admin-form-field">
                    <label for="customer_id">{{ __('ui.customer') }}</label>
                    <select id="customer_id" name="customer_id" required @error('customer_id') aria-invalid="true" @enderror>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id', $bill->customer_id) == $customer->id)>{{ $customer->name }} — {{ $customer->phone }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="admin-form-field">
                    <label for="amount">{{ __('ui.amount_afn') }}</label>
                    <input id="amount" type="number" name="amount" min="0" step="0.01" value="{{ old('amount', $bill['amount']) }}" required @error('amount') aria-invalid="true" @enderror>
                    @error('amount')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="admin-form-field">
                    <label for="due_date">{{ __('ui.payment_due_date') }} <span class="admin-field-optional">{{ __('ui.optional') }}</span></label>
                    <input id="due_date" type="date" name="due_date" value="{{ old('due_date', $bill->due_date?->format('Y-m-d')) }}" @error('due_date') aria-invalid="true" @enderror>
                    @error('due_date')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="admin-form-field">
                    <label for="status">{{ __('ui.payment_status') }}</label>
                    <select id="status" name="status" required @error('status') aria-invalid="true" @enderror>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $bill->status) === $status)>{{ __('ui.'.strtolower($status)) }}</option>
                        @endforeach
                    </select>
                    <small class="admin-form-help">{{ __('ui.overdue_auto') }}</small>
                    @error('status')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="admin-form-actions">
                <button class="admin-button" type="submit">{{ __('ui.update_bill') }}</button>
                <a class="admin-button admin-button-cancel" href="{{ route('billing.index') }}">{{ __('ui.cancel') }}</a>
            </div>
        </form>
    </section>
@endsection
