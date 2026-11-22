@extends('layouts.management')

@section('title', __('ui.edit_service').' | AWCC')
@section('topbar_title', __('ui.edit_service'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<h1>{{ __('ui.edit_service') }}</h1>

    @if ($errors->any())
        <div class="card">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('services.update', $service['id']) }}"
              method="POST">
            @csrf
            @method('PUT')

            <p>
                <label>{{ __('ui.service_name') }}</label><br>
                <input type="text" name="name"
                       value="{{ old('name', $service['name']) }}" required>
            </p>

            <p>
                <label>{{ __('ui.description') }}</label><br>
                <textarea name="description" required>{{ old('description', $service['description']) }}</textarea>
            </p>

            <p>
                <label>{{ __('ui.price_afn') }}</label><br>
                <input type="number" name="price" min="0" step="0.01"
                       value="{{ old('price', $service['price']) }}" required>
            </p>

            <p>
                <label>{{ __('ui.status') }}</label><br>
                <select name="status" required>
                    <option value="Active"
                        {{ old('status', $service['status']) == 'Active' ? 'selected' : '' }}>
                        {{ __('ui.status_active') }}
                    </option>
                    <option value="Inactive"
                        {{ old('status', $service['status']) == 'Inactive' ? 'selected' : '' }}>
                        {{ __('ui.status_inactive') }}
                    </option>
                </select>
            </p>

            <button class="admin-button" type="submit">{{ __('ui.update_service') }}</button>
            <a class="admin-button admin-button-cancel" href="{{ route('services.index') }}">{{ __('ui.cancel') }}</a>
        </form>
    </div>
@endsection
