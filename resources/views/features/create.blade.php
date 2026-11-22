@extends('layouts.management')

@section('title', __('ui.add_feature').' | AWCC')
@section('topbar_title', __('ui.add_feature'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<div class="page-heading">
        <div>
            <h1>{{ __('ui.new_feature') }}</h1>
            <p class="muted">{{ __('ui.create_feature_description') }}</p>
        </div>

        <a href="{{ route('features.index') }}" class="admin-button admin-button-cancel">
            {{ __('ui.back_to') }} {{ __('ui.features') }}
        </a>
    </div>

    <div class="card">

        <form action="{{ route('features.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="title">{{ __('ui.feature_title') }}</label>
                <input type="text" id="title" name="title"
                       value="{{ old('title') }}"
                       placeholder="{{ __('ui.enter_feature_title') }}" required>
                @error('title')
                    <p style="color:red;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">{{ __('ui.description') }}</label>
                <textarea id="description" name="description"
                          rows="4" placeholder="{{ __('ui.enter_description') }}"
                          required>{{ old('description') }}</textarea>
                @error('description')
                    <p style="color:red;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="icon">{{ __('ui.icon') }}</label>
                <input type="text" id="icon" name="icon"
                       value="{{ old('icon') }}"
                       placeholder="{{ __('ui.example_icon') }}">
                @error('icon')
                    <p style="color:red;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="points">{{ __('ui.feature_points') }}</label>
                <textarea id="points" name="points" rows="5"
                          placeholder="{{ __('ui.each_point_new_line') }}"
                          required>{{ old('points') }}</textarea>
                <small class="muted">{{ __('ui.separate_lines_help') }}</small>
                @error('points')
                    <p style="color:red;">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="admin-button">
                {{ __('ui.save_feature') }}
            </button>

            <a href="{{ route('features.index') }}" class="admin-button admin-button-cancel">
                {{ __('ui.cancel') }}
            </a>

        </form>

    </div>
@endsection
