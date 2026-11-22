@extends('layouts.management')

@section('title', __('ui.feature_details').' | AWCC')
@section('topbar_title', __('ui.feature_details'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<div class="page-heading">
        <div>
            <h1>{{ __('ui.feature_details') }}</h1>
            <p class="muted">{{ __('ui.feature_details_description') }}</p>
        </div>

        <a href="{{ route('features.index') }}" class="admin-button admin-button-cancel">
            {{ __('ui.back_to') }} {{ __('ui.features') }}
        </a>
    </div>

    <div class="card">

        <div class="details">

            <div class="detail-item">
                <strong>{{ __('ui.id') }}</strong>
                {{ $feature['id'] }}
            </div>

            <div class="detail-item">
                <strong>{{ __('ui.icon') }}</strong>
                {{ $feature['icon'] ?? '—' }}
            </div>

            <div class="detail-item">
                <strong>{{ __('ui.feature_title') }}</strong>
                {{ $feature['title'] }}
            </div>

            <div class="detail-item">
                <strong>{{ __('ui.description') }}</strong>
                {{ $feature['description'] }}
            </div>

        </div>

        <hr style="margin: 25px 0; border: 1px solid #e4eaf2;">

        <h3>{{ __('ui.feature_points') }}</h3>

        <ul style="padding-left: 25px;">
            @forelse($feature['points'] ?? [] as $point)
                <li style="margin-bottom: 10px;">
                    {{ $point }}
                </li>
            @empty
                <li>{{ __('ui.no_feature_points') }}</li>
            @endforelse
        </ul>

        <div style="margin-top: 25px;">
            <a href="{{ route('features.edit', $feature['id']) }}"
               class="admin-button admin-button-edit">
                {{ __('ui.edit_feature') }}
            </a>

            <a href="{{ route('features.index') }}"
               class="admin-button admin-button-cancel">
                {{ __('ui.back') }}
            </a>
        </div>

    </div>
@endsection
