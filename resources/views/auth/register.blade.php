@extends('layouts.app')

@section('title', __('ui.register_title'))

@push('styles')
    <style>
        .auth-screen { min-height: 60vh; display: grid; place-items: center; padding: 48px 20px; background: #f3f6fa; }
        .auth-card { box-sizing: border-box; width: min(90%, 400px); padding: 2rem; border-radius: 12px; background: #fff; box-shadow: 0 8px 30px #152b4618; font-family: Arial, sans-serif; }
        .auth-card label { display: block; margin: 1rem 0 .4rem; }
        .auth-card input { box-sizing: border-box; width: 100%; padding: .75rem; border: 1px solid #ccd4df; border-radius: 6px; }
        .auth-card button { width: 100%; margin-top: 1.2rem; padding: .8rem; border: 0; border-radius: 6px; background: #174ea6; color: #fff; cursor: pointer; }
        .auth-card .error { color: #b42318; }
    </style>
@endpush

@section('content')
    <section class="auth-screen">
        <div class="auth-card">
            <h1>{{ __('ui.create_account') }}</h1>
            @if ($errors->any())<div class="error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <label for="name">{{ __('ui.name') }}</label>
                <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
                <label for="email">{{ __('ui.email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
                <label for="phone">{{ __('ui.phone') }}</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel">
                <label for="password">{{ __('ui.password') }}</label>
                <input id="password" name="password" type="password" required autocomplete="new-password">
                <label for="password_confirmation">{{ __('ui.confirm_password') }}</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                <button type="submit">{{ __('ui.register') }}</button>
            </form>
            <p>{{ __('ui.already_registered') }} <a href="{{ route('login') }}">{{ __('ui.sign_in') }}</a></p>
        </div>
    </section>
@endsection
