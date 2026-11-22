
<footer class="main-footer">
    <div class="container footer-container">

        <div class="footer-section">
            <h3>{{ __('public.awcc_system') }}</h3>
            <p>
                {{ __('public.company_description') }}
            </p>
        </div>

        <div class="footer-section">
            <h3>{{ __('public.important_links') }}</h3>
            <ul>
                <li><a href="{{ url('/index') }}">{{ __('ui.home') }}</a></li>
                <li><a href="{{ url('/features') }}">{{ __('ui.features') }}</a></li>
                <li><a href="{{ url('/customers') }}">{{ __('ui.customers') }}</a></li>
                <li><a href="{{ url('/simcards') }}">{{ __('ui.sim_cards') }}</a></li>
                <li><a href="{{ url('/billing') }}">{{ __('ui.billing') }}</a></li>
                <li><a href="{{ url('/contact') }}">{{ __('ui.contact') }}</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h3>{{ __('public.our_services') }}</h3>
            <ul>
                <li>{{ __('public.internet_services') }}</li>
                <li>{{ __('public.voice_services') }}</li>
                <li>{{ __('public.sms_services') }}</li>
                <li>{{ __('public.sim_management_service') }}</li>
                <li>{{ __('public.billing_management_service') }}</li>
            </ul>
        </div>

        <div class="footer-section">
            <h3>{{ __('public.connect_with_us') }}</h3>
            <p>{{ __('public.address') }}: کابل، افغانستان</p>
            <p>{{ __('public.telephone') }}: 0705096313</p>
            <p>{{ __('ui.email') }}: info@awcc.af</p>

            <div class="footer-social" aria-label="{{ __('public.social_networks') }}">
                <span aria-hidden="true">f</span>
                <span aria-hidden="true">X</span>
                <span aria-hidden="true">◎</span>
                <span aria-hidden="true">in</span>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© {{ date('Y') }} {{ __('public.awcc_system') }}. {{ __('public.all_rights_reserved') }}</p>
    </div>
</footer>
