@extends('layouts.management')

@section('title', __('ui.contact_message_details').' | AWCC')
@section('topbar_title', __('ui.contact_message_details'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<h1>{{ __('ui.contact_message_details') }}</h1>

    <div class="card">
        <p><strong>{{ __('ui.id') }}:</strong> {{ $message['id'] }}</p>
        <p><strong>{{ __('ui.name') }}:</strong> {{ $message['name'] }}</p>
        <p><strong>{{ __('ui.email') }}:</strong> {{ $message['email'] }}</p>
        <p><strong>{{ __('ui.subject') }}:</strong> {{ $message['subject'] }}</p>
        <p><strong>{{ __('ui.message') }}:</strong></p>
        <p>{{ $message['message'] }}</p>
        <p><strong>{{ __('ui.status') }}:</strong> {{ __('ui.'.strtolower($message['status'])) }}</p>

        <a class="admin-button admin-button-edit"
           href="{{ route('contact-messages.edit', $message['id']) }}">
            {{ __('ui.edit') }}
        </a>

        <a class="admin-button admin-button-cancel"
           href="{{ route('contact-messages.index') }}">
            {{ __('ui.back_to_messages') }}
        </a>
    </div>
@endsection
