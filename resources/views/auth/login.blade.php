@extends('layouts.app')

@section('title', __('ui.login_title'))

@push('styles')
    <style>
        .auth-screen { min-height: 60vh; display: grid; place-items: center; padding: 48px 20px; background: #f3f6fa; }
        .auth-card { box-sizing: border-box; width: min(90%, 400px); padding: 2rem; border-radius: 12px; background: #fff; box-shadow: 0 8px 30px #152b4618; font-family: Arial, sans-serif; }
        .auth-card label { display: block; margin: 1rem 0 .4rem; }
        .auth-card input { box-sizing: border-box; width: 100%; padding: .75rem; border: 1px solid #ccd4df; border-radius: 6px; }
        .auth-card input[type="checkbox"] { width: auto; }
        .auth-card button { width: 100%; margin-top: 1.2rem; padding: .8rem; border: 0; border-radius: 6px; background: #174ea6; color: #fff; cursor: pointer; }
        .auth-card .error { color: #b42318; }
        .auth-card .success { color: #067647; }
    </style>
@endpush

@section('content')
    <section class="auth-screen">
        <div class="auth-card">
            <h1>{{ __('ui.sign_in_title') }}</h1>
            @if (session('success'))<p class="success">{{ session('success') }}</p>@endif
            @if ($errors->any())<div class="error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <label for="email">{{ __('ui.email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                <label for="password">{{ __('ui.password') }}</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
                <label><input type="checkbox" name="remember" value="1"> {{ __('ui.remember_me') }}</label>
                <button type="submit">{{ __('ui.sign_in') }}</button>
            </form>
            <p>{{ __('ui.need_account') }} <a href="{{ route('register') }}">{{ __('ui.register') }}</a></p>
        </div>
    </section>
@endsection
