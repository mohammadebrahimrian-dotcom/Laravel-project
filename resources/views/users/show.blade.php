@extends('layouts.management')

@section('title', __('ui.user_details').' | AWCC')
@section('topbar_title', __('ui.user_details'))
@section('content')
<h1>{{ __('ui.user_details') }}</h1>

    <p><strong>{{ __('ui.id') }}:</strong> {{ $user['id'] }}</p>
    <p><strong>{{ __('ui.name') }}:</strong> {{ $user['name'] }}</p>
    <p><strong>{{ __('ui.email') }}:</strong> {{ $user['email'] }}</p>
    <p><strong>{{ __('ui.phone') }}:</strong> {{ $user['phone'] }}</p>
    <p><strong>{{ __('ui.role') }}:</strong> {{ __('ui.role_'.strtolower($user['role'])) }}</p>
    <p><strong>{{ __('ui.status') }}:</strong> {{ __('ui.status_'.strtolower($user['status'])) }}</p>

    <a class="admin-button admin-button-edit" href="{{ route('users.edit', $user['id']) }}">{{ __('ui.edit_user') }}</a>
    |
    <a class="admin-button admin-button-cancel" href="{{ route('users.index') }}">{{ __('ui.back_to') }} {{ __('ui.users') }}</a>
@endsection
