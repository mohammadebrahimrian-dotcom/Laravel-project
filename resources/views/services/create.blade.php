@extends('layouts.management')

@section('title', __('ui.add_service').' | AWCC')
@section('topbar_title', __('ui.add_service'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<h1>{{ __('ui.add_service') }}</h1>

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
        <form action="{{ route('services.store') }}" method="POST">
            @csrf

            <p>
                <label>{{ __('ui.service_name') }}</label><br>
                <input type="text" name="name"
                       value="{{ old('name') }}" required>
            </p>

            <p>
                <label>{{ __('ui.description') }}</label><br>
                <textarea name="description" required>{{ old('description') }}</textarea>
            </p>

            <p>
                <label>{{ __('ui.price_afn') }}</label><br>
                <input type="number" name="price" min="0" step="0.01"
                       value="{{ old('price') }}" required>
            </p>

            <p>
                <label>{{ __('ui.status') }}</label><br>
                <select name="status" required>
                    <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>{{ __('ui.status_active') }}</option>
                    <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>{{ __('ui.status_inactive') }}</option>
                </select>
            </p>

            <button class="admin-button" type="submit">{{ __('ui.save_service') }}</button>
            <a class="admin-button admin-button-cancel" href="{{ route('services.index') }}">{{ __('ui.cancel') }}</a>
        </form>
    </div>
@endsection
