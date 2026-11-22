<div class="admin-toast-region" aria-label="{{ __('ui.notifications') }}">
    @foreach (['success' => __('ui.success'), 'error' => __('ui.error'), 'warning' => __('ui.warning'), 'status' => __('ui.status_label')] as $key => $label)
        @if (session()->has($key))
            <div
                class="admin-toast admin-toast-{{ $key }}"
                role="{{ $key === 'error' ? 'alert' : 'status' }}"
                aria-live="{{ $key === 'error' ? 'assertive' : 'polite' }}"
                aria-atomic="true"
                data-management-toast
                @if ($key !== 'error') data-toast-autohide="true" @endif
            >
                <span class="admin-toast-indicator" aria-hidden="true"></span>
                <div class="admin-toast-copy">
                    <strong>{{ $label }}</strong>
                    <p>{{ session($key) }}</p>
                </div>
                <button class="admin-toast-dismiss" type="button" aria-label="{{ __('ui.dismiss') }} {{ strtolower($label) }} {{ __('ui.notifications') }}" data-toast-dismiss>
                    <x-icon name="x" />
                </button>
            </div>
        @endif
    @endforeach

    @if ($errors->any())
        <div class="admin-toast admin-toast-error admin-validation-toast" role="alert" aria-live="assertive" aria-atomic="true" data-management-toast>
            <span class="admin-toast-indicator" aria-hidden="true"></span>
            <div class="admin-toast-copy">
                <strong>{{ __('ui.review_form') }}</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button class="admin-toast-dismiss" type="button" aria-label="{{ __('ui.dismiss_validation_errors') }}" data-toast-dismiss>
                <x-icon name="x" />
            </button>
        </div>
    @endif
</div>
