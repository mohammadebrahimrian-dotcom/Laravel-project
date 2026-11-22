<form class="language-switcher" action="{{ route('locale.update') }}" method="POST" aria-label="{{ __('ui.language') }}">
    @csrf
    <label class="sr-only" for="{{ $id ?? 'language-switcher' }}">{{ __('ui.language') }}</label>
    <select id="{{ $id ?? 'language-switcher' }}" name="locale" onchange="this.form.submit()">
        <option value="en" @selected(app()->getLocale() === 'en')>English</option>
        <option value="ps" @selected(app()->getLocale() === 'ps') lang="ps">پښتو</option>
        <option value="fa" @selected(app()->getLocale() === 'fa') lang="fa">دری</option>
    </select>
    <button type="submit">{{ __('ui.change_language') }}</button>
</form>
