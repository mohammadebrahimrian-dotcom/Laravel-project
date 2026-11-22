@extends('layouts.management')

@section('title', __('ui.service_details').' | AWCC')
@section('topbar_title', __('ui.service_details'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<h1>{{ __('ui.service_details') }}</h1>

    <div class="card">
        <p><strong>{{ __('ui.id') }}:</strong> {{ $service['id'] }}</p>
        <p><strong>{{ __('ui.name') }}:</strong> {{ $service['name'] }}</p>
        <p><strong>{{ __('ui.description') }}:</strong> {{ $service['description'] }}</p>
        <p><strong>{{ __('ui.price') }}:</strong> {{ number_format($service['price'], 2) }} AFN</p>
        <p><strong>{{ __('ui.status') }}:</strong> {{ __('ui.status_'.strtolower($service['status'])) }}</p>

        <a class="admin-button admin-button-edit"
           href="{{ route('services.edit', $service['id']) }}">{{ __('ui.edit') }}</a>

        <a class="admin-button admin-button-cancel"
           href="{{ route('services.index') }}">{{ __('ui.back_to') }} {{ __('ui.services') }}</a>
    </div>
    <h3>{{ __('ui.subscribed_customers') }}</h3>
    <ul>@forelse ($service->customers as $customer)<li>{{ $customer->name }} ({{ $customer->phone }})</li>@empty<li>{{ __('ui.no_customers_subscribed') }}</li>@endforelse</ul>
@endsection
