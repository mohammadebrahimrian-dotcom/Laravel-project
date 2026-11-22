@extends('layouts.management')

@section('title', __('ui.edit_customer').' | AWCC')
@section('page_heading', __('ui.edit_customer'))
@section('topbar_title', __('ui.customers'))
@section('page_description', __('ui.update_customer_description'))

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('customers.index') }}">{{ __('ui.customers') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ __('ui.edit') }}</span>
@endsection

@section('content')
    <section class="admin-form-panel" aria-labelledby="customer-form-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="customer-form-heading">{{ __('ui.customer_information') }}</h2>
                <p>{{ __('ui.save_changes_help') }}</p>
            </div>
        </div>

        <form action="{{ route('customers.update', $customer['id']) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="admin-form-grid">
                <div class="admin-form-field">
                    <label for="name">{{ __('ui.customer_name') }}</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $customer['name']) }}" autocomplete="name" required @error('name') aria-invalid="true" @enderror>
                    @error('name')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="admin-form-field">
                    <label for="phone">{{ __('ui.phone_number') }}</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone', $customer['phone']) }}" autocomplete="tel" required @error('phone') aria-invalid="true" @enderror>
                    @error('phone')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="admin-form-field">
                    <label for="email">{{ __('ui.email_address') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $customer['email']) }}" autocomplete="email" required @error('email') aria-invalid="true" @enderror>
                    @error('email')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="admin-form-field">
                    <label for="user_id">{{ __('ui.linked_account') }} <span class="admin-field-optional">{{ __('ui.optional') }}</span></label>
                    <select id="user_id" name="user_id" @error('user_id') aria-invalid="true" @enderror>
                        <option value="">{{ __('ui.no_account_linked') }}</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id', $customer->user_id) == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @error('user_id')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <fieldset class="admin-selection-group">
                    <legend>{{ __('ui.subscribed_services') }} <span class="admin-field-optional">{{ __('ui.optional') }}</span></legend>
                    @forelse ($services as $service)
                        <label class="admin-checkbox-option">
                            <input type="checkbox" name="service_ids[]" value="{{ $service->id }}" @checked(in_array($service->id, old('service_ids', $selectedServices)))>
                            <span>{{ $service->name }}</span>
                        </label>
                    @empty
                        <p class="admin-form-help">{{ __('ui.no_services_available') }}</p>
                    @endforelse
                    @error('service_ids')<span class="admin-field-error">{{ $message }}</span>@enderror
                </fieldset>
            </div>

            <div class="admin-form-actions">
                <button class="admin-button" type="submit">{{ __('ui.update_customer') }}</button>
                <a class="admin-button admin-button-cancel" href="{{ route('customers.index') }}">{{ __('ui.cancel') }}</a>
            </div>
        </form>
    </section>
@endsection
