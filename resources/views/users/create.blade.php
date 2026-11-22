@extends('layouts.management')

@section('title', __('ui.create_user').' | AWCC')
@section('topbar_title', __('ui.create_user'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<h1>{{ __('ui.create_user') }}</h1>
    <div class="card">
        @if ($errors->any())<ul>@foreach ($errors->all() as $error)<li class="text-danger">{{ $error }}</li>@endforeach</ul>@endif
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="form-group"><label for="name">{{ __('ui.name') }}</label><input id="name" name="name" value="{{ old('name') }}" required></div>
            <div class="form-group"><label for="email">{{ __('ui.email') }}</label><input id="email" name="email" type="email" value="{{ old('email') }}" required></div>
            <div class="form-group"><label for="phone">{{ __('ui.phone') }}</label><input id="phone" name="phone" value="{{ old('phone') }}" required></div>
            <div class="form-group"><label for="role">{{ __('ui.role') }}</label><select id="role" name="role" required>@foreach (['Admin', 'Employee', 'Customer'] as $role)<option value="{{ $role }}" @selected(old('role', 'Customer') === $role)>{{ __('ui.role_'.strtolower($role)) }}</option>@endforeach</select></div>
            <div class="form-group"><label for="status">{{ __('ui.status') }}</label><select id="status" name="status" required>@foreach (['Active', 'Inactive'] as $status)<option value="{{ $status }}" @selected(old('status', 'Active') === $status)>{{ __('ui.status_'.strtolower($status)) }}</option>@endforeach</select></div>
            <div class="form-group"><label for="password">{{ __('ui.password') }}</label><input id="password" name="password" type="password" minlength="8" required autocomplete="new-password"></div>
            <div class="form-group"><label for="password_confirmation">{{ __('ui.confirm_password') }}</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required autocomplete="new-password"></div>
            <button class="admin-button" type="submit">{{ __('ui.save_user') }}</button>
            <a class="admin-button admin-button-cancel" href="{{ route('users.index') }}">{{ __('ui.cancel') }}</a>
        </form>
    </div>
@endsection
