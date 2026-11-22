@extends('layouts.management')

@section('title', __('ui.edit_sim_card').' | AWCC')
@section('page_heading', __('ui.edit_sim_card'))
@section('topbar_title', __('ui.sim_cards'))
@section('page_description', __('ui.update_simcard_description'))

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('simcards.index') }}">{{ __('ui.sim_cards') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ __('ui.edit') }}</span>
@endsection

@section('content')
    <section class="admin-form-panel" aria-labelledby="simcard-form-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="simcard-form-heading">{{ __('ui.simcard_info') }}</h2>
                <p>{{ __('ui.save_changes_help') }}</p>
            </div>
        </div>

        <form action="{{ route('simcards.update', $simcard['id']) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="admin-form-grid">
                <div class="admin-form-field">
                    <label for="customer_id">{{ __('ui.customer') }} <span class="admin-field-optional">{{ __('ui.optional') }}</span></label>
                    <select id="customer_id" name="customer_id" @error('customer_id') aria-invalid="true" @enderror>
                        <option value="">{{ __('ui.no_customer_linked') }}</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id', $simcard->customer_id) == $customer->id)>{{ $customer->name }} — {{ $customer->phone }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="admin-form-field">
                    <label for="number">{{ __('ui.phone_number') }}</label>
                    <input id="number" type="tel" name="number" value="{{ old('number', $simcard['number']) }}" autocomplete="tel" required @error('number') aria-invalid="true" @enderror>
                    @error('number')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="admin-form-field">
                    <label for="type">{{ __('ui.sim_type') }}</label>
                    <select id="type" name="type" required @error('type') aria-invalid="true" @enderror>
                        <option value="Prepaid" @selected(old('type', $simcard['type']) === 'Prepaid')>{{ __('ui.prepaid') }}</option>
                        <option value="Postpaid" @selected(old('type', $simcard['type']) === 'Postpaid')>{{ __('ui.postpaid') }}</option>
                    </select>
                    @error('type')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="admin-form-field">
                    <label for="status">{{ __('ui.status') }}</label>
                    <select id="status" name="status" required @error('status') aria-invalid="true" @enderror>
                        <option value="Active" @selected(old('status', $simcard['status']) === 'Active')>{{ __('ui.status_active') }}</option>
                        <option value="Inactive" @selected(old('status', $simcard['status']) === 'Inactive')>{{ __('ui.status_inactive') }}</option>
                    </select>
                    @error('status')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="admin-form-actions">
                <button class="admin-button" type="submit">{{ __('ui.update_simcard') }}</button>
                <a class="admin-button admin-button-cancel" href="{{ route('simcards.index') }}">{{ __('ui.cancel') }}</a>
            </div>
        </form>
    </section>
@endsection
