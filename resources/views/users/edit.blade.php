@extends('layouts.management')

@section('title', __('ui.edit_user').' | AWCC')
@section('topbar_title', __('ui.edit_user'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<h1>{{ __('ui.edit_user') }}</h1>
    <div class="card">
        @if ($errors->any())<ul>@foreach ($errors->all() as $error)<li class="text-danger">{{ $error }}</li>@endforeach</ul>@endif
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group"><label for="name">{{ __('ui.name') }}</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
            <div class="form-group"><label for="email">{{ __('ui.email') }}</label><input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required></div>
            <div class="form-group"><label for="phone">{{ __('ui.phone') }}</label><input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required></div>
            <div class="form-group"><label for="role">{{ __('ui.role') }}</label><select id="role" name="role" required>@foreach (['Admin', 'Employee', 'Customer'] as $role)<option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ __('ui.role_'.strtolower($role)) }}</option>@endforeach</select></div>
            <div class="form-group"><label for="status">{{ __('ui.status') }}</label><select id="status" name="status" required>@foreach (['Active', 'Inactive'] as $status)<option value="{{ $status }}" @selected(old('status', $user->status) === $status)>{{ __('ui.status_'.strtolower($status)) }}</option>@endforeach</select></div>
            <div class="form-group"><label for="password">{{ __('ui.new_password_optional') }}</label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password"></div>
            <div class="form-group"><label for="password_confirmation">{{ __('ui.confirm_new_password') }}</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password"></div>
            <button class="admin-button" type="submit">{{ __('ui.update_user') }}</button>
            <a class="admin-button admin-button-cancel" href="{{ route('users.index') }}">{{ __('ui.cancel') }}</a>
        </form>
    </div>
@endsection
