@php
    $profilePhotoPath = auth()->user()->profile_photo_path;
    $profilePhotoAvailable = filled($profilePhotoPath)
        && \Illuminate\Support\Facades\Storage::disk('local')->exists($profilePhotoPath);
    $profilePhotoVersion = $profilePhotoAvailable
        ? substr(hash('sha256', $profilePhotoPath), 0, 12)
        : null;
@endphp

<header class="admin-topbar">
    <div class="admin-topbar-start">
        <button
            class="admin-menu-toggle"
            type="button"
            aria-label="{{ __('ui.open_navigation') }}"
            aria-controls="management-sidebar"
            aria-expanded="false"
            data-open-label="{{ __('ui.open_navigation') }}"
            data-close-label="{{ __('ui.close_navigation') }}"
            data-sidebar-toggle
        >
            <x-icon name="menu" />
        </button>
        <div class="admin-topbar-context">
            <span class="admin-topbar-eyebrow">AWCC {{ __('ui.workspace') }}</span>
            <span class="admin-topbar-title">@yield('topbar_title', __('ui.management'))</span>
        </div>
    </div>

    <a class="admin-notifications" href="{{ route('contact-messages.index') }}" aria-label="{{ __('ui.notifications') }}: {{ __('ui.contact_messages') }}">
        <x-icon name="bell" />
        <span>{{ __('ui.notifications') }}</span>
    </a>

    <details class="admin-account-menu" @if ($errors->has('photo')) open @endif>
        <summary class="admin-profile" aria-label="{{ __('ui.account_menu_for', ['name' => auth()->user()->name]) }}">
            <span class="admin-profile-avatar">
                @if ($profilePhotoAvailable)
                    <img src="{{ route('manage.profile.photo', ['v' => $profilePhotoVersion]) }}" alt="{{ __('ui.profile_photo_for', ['name' => auth()->user()->name]) }}" width="40" height="40">
                @else
                    <x-icon name="user" />
                @endif
            </span>
            <span class="admin-profile-copy">
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ auth()->user()->role }}</small>
            </span>
            <x-icon name="chevron-down" class="admin-account-chevron" />
        </summary>
        <div class="admin-account-dropdown">
            @include('partials.language-switcher', ['id' => 'management-language-switcher'])
            <span class="admin-account-email">{{ auth()->user()->email }}</span>
            <a class="admin-button admin-button-compact" href="{{ route('profile.show') }}">{{ __('ui.profile') }}</a>
            <section class="admin-photo-settings" aria-labelledby="profile-photo-heading">
                <strong id="profile-photo-heading">{{ __('ui.profile_photo') }}</strong>
                <form action="{{ route('manage.profile.photo.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="admin-photo-upload" for="profile-photo-input">
                        <x-icon name="upload" />
                        <span>{{ __('ui.choose_profile_photo') }}</span>
                    </label>
                    <input id="profile-photo-input" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required>
                    <small>{{ __('ui.profile_photo_help') }}</small>
                    @error('photo')
                        <small class="admin-photo-error" role="alert">{{ $message }}</small>
                    @enderror
                    <button class="admin-button admin-button-compact" type="submit">{{ __('ui.upload_photo') }}</button>
                </form>
                @if ($profilePhotoAvailable)
                    <form action="{{ route('manage.profile.photo.destroy') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="admin-button admin-button-cancel admin-button-compact" type="submit">
                            <x-icon name="trash-2" />
                            {{ __('ui.remove_photo') }}
                        </button>
                    </form>
                @endif
            </section>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="admin-button admin-button-cancel admin-button-compact" type="submit">
                    <x-icon name="log-out" />
                    {{ __('ui.logout') }}
                </button>
            </form>
        </div>
    </details>
</header>
