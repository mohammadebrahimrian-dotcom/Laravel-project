@extends('layouts.management')

@section('title', __('ui.edit_feature').' | AWCC')
@section('topbar_title', __('ui.edit_feature'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<div class="page-heading">
        <div>
            <h1>{{ __('ui.edit_feature') }}</h1>
            <p class="muted">{{ __('ui.edit_feature_description') }}</p>
        </div>

        <a href="{{ route('features.index') }}" class="admin-button admin-button-cancel">
            {{ __('ui.back_to') }} {{ __('ui.features') }}
        </a>
    </div>

    <div class="card">

        <form action="{{ route('features.update', $feature['id']) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">{{ __('ui.feature_title') }}</label>
                <input type="text" id="title" name="title"
                       value="{{ old('title', $feature['title']) }}" required>
                @error('title')
                    <p style="color:red;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">{{ __('ui.description') }}</label>
                <textarea id="description" name="description"
                          rows="4" required>{{ old('description', $feature['description']) }}</textarea>
                @error('description')
                    <p style="color:red;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="icon">{{ __('ui.icon') }}</label>
                <input type="text" id="icon" name="icon"
                       value="{{ old('icon', $feature['icon'] ?? '') }}">
                @error('icon')
                    <p style="color:red;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="points">{{ __('ui.feature_points') }}</label>
                <textarea id="points" name="points" rows="5" required>{{ old('points', implode("\n", $feature['points'] ?? [])) }}</textarea>
                <small class="muted">{{ __('ui.separate_lines_help') }}</small>
                @error('points')
                    <p style="color:red;">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="admin-button">
                {{ __('ui.update_feature') }}
            </button>

            <a href="{{ route('features.index') }}" class="admin-button admin-button-cancel">
                {{ __('ui.cancel') }}
            </a>

        </form>

    </div>
@endsection
