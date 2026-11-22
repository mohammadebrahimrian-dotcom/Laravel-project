@extends('layouts.management')

@section('title', __('ui.add_customer_title').' | AWCC')
@section('page_heading', __('ui.add_customer_title'))
@section('topbar_title', __('ui.customers'))
@section('page_description', __('ui.create_customer_description'))

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('customers.index') }}">{{ __('ui.customers') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ __('ui.add') }}</span>
@endsection

@section('content')
    <section class="admin-form-panel" aria-labelledby="customer-form-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="customer-form-heading">{{ __('ui.customer_information') }}</h2>
                <p>{{ __('ui.create_customer_form_help') }}</p>
            </div>
        </div>

        <form action="{{ route('customers.store') }}" method="POST">
            @csrf

            <div class="admin-form-grid">
                <div class="admin-form-field">
                    <label for="name">{{ __('ui.customer_name') }}</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required @error('name') aria-invalid="true" @enderror>
                    @error('name')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="admin-form-field">
                    <label for="phone">{{ __('ui.phone_number') }}</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required @error('phone') aria-invalid="true" @enderror>
                    @error('phone')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="admin-form-field">
                    <label for="email">{{ __('ui.email_address') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required @error('email') aria-invalid="true" @enderror>
                    @error('email')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="admin-form-field">
                    <label for="user_id">{{ __('ui.linked_account') }} <span class="admin-field-optional">{{ __('ui.optional') }}</span></label>
                    <select id="user_id" name="user_id" @error('user_id') aria-invalid="true" @enderror>
                        <option value="">{{ __('ui.no_account_linked') }}</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @error('user_id')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <fieldset class="admin-selection-group">
                    <legend>{{ __('ui.subscribed_services') }} <span class="admin-field-optional">{{ __('ui.optional') }}</span></legend>
                    @forelse ($services as $service)
                        <label class="admin-checkbox-option">
                            <input type="checkbox" name="service_ids[]" value="{{ $service->id }}" @checked(in_array($service->id, old('service_ids', [])))>
                            <span>{{ $service->name }}</span>
                        </label>
                    @empty
                        <p class="admin-form-help">{{ __('ui.no_services_available') }}</p>
                    @endforelse
                    @error('service_ids')<span class="admin-field-error">{{ $message }}</span>@enderror
                </fieldset>
            </div>

            <div class="admin-form-actions">
                <button class="admin-button" type="submit">{{ __('ui.save_customer') }}</button>
                <a class="admin-button admin-button-cancel" href="{{ route('customers.index') }}">{{ __('ui.cancel') }}</a>
            </div>
        </form>
    </section>
@endsection
