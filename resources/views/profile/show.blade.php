@extends('layouts.app')

@section('title', __('ui.profile'))

@push('styles')
    <style>
        .profile-screen { padding: 48px 20px; background: #f3f6fa; }
        .profile-grid { width: min(100%, 980px); margin: 0 auto; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
        .profile-card { padding: 24px; border-radius: 12px; background: #fff; box-shadow: 0 8px 30px #152b4618; }
        .profile-card h1, .profile-card h2 { margin-top: 0; color: #231f20; }
        .profile-card label { display: block; margin: 14px 0 6px; }
        .profile-card input { box-sizing: border-box; width: 100%; padding: .75rem; border: 1px solid #ccd4df; border-radius: 6px; }
        .profile-card button { margin-top: 16px; padding: .75rem 1rem; border: 0; border-radius: 6px; background: #0068b7; color: #fff; cursor: pointer; }
        .profile-card .danger { background: #b42318; }
        .profile-alert { grid-column: 1 / -1; padding: 12px 16px; border-radius: 8px; background: #e8f7ee; color: #176b3a; }
        .profile-errors { color: #b42318; }
        .profile-avatar { width: 112px; height: 112px; border-radius: 50%; object-fit: cover; background: #eef3f8; }
        @media (max-width: 720px) { .profile-grid { grid-template-columns: 1fr; } }
    </style>
@endpush

@section('content')
    <section class="profile-screen">
        <div class="profile-grid">
            @if (session('success'))
                <div class="profile-alert" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="profile-alert profile-errors" role="alert">
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <article class="profile-card">
                <h1>{{ __('ui.profile') }}</h1>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')
                    <label for="profile-name">{{ __('ui.name') }}</label>
                    <input id="profile-name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                    <label for="profile-email">{{ __('ui.email') }}</label>
                    <input id="profile-email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                    <label for="profile-phone">{{ __('ui.phone') }}</label>
                    <input id="profile-phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" required autocomplete="tel">
                    <button type="submit">{{ __('ui.update_profile') }}</button>
                </form>
            </article>

            <article class="profile-card">
                <h2>{{ __('ui.profile_photo') }}</h2>
                @if ($user->profile_photo_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($user->profile_photo_path))
                    <img class="profile-avatar" src="{{ route('profile.photo') }}" alt="{{ __('ui.profile_photo_for', ['name' => $user->name]) }}">
                @endif
                <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data">
                    @csrf
                    <label for="profile-photo">{{ __('ui.choose_profile_photo') }}</label>
                    <input id="profile-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required>
                    <button type="submit">{{ __('ui.upload_photo') }}</button>
                </form>
                @if ($user->profile_photo_path)
                    <form method="POST" action="{{ route('profile.photo.destroy') }}">
                        @csrf
                        @method('DELETE')
                        <button class="danger" type="submit">{{ __('ui.remove_photo') }}</button>
                    </form>
                @endif
            </article>

            <article class="profile-card">
                <h2>{{ __('ui.change_password') }}</h2>
                <form method="POST" action="{{ route('profile.password.update') }}">
                    @csrf
                    @method('PATCH')
                    <label for="current-password">{{ __('ui.current_password') }}</label>
                    <input id="current-password" name="current_password" type="password" required autocomplete="current-password">
                    <label for="new-password">{{ __('ui.new_password') }}</label>
                    <input id="new-password" name="password" type="password" required autocomplete="new-password">
                    <label for="new-password-confirmation">{{ __('ui.confirm_password') }}</label>
                    <input id="new-password-confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                    <button type="submit">{{ __('ui.update_password') }}</button>
                </form>
            </article>
        </div>
    </section>
@endsection
