@extends('layouts.app')

@section('title', __('public.contact_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')
<!-- Page Header -->

    <section class="page-header">
        <div class="container">
            <h1>{{ __('public.contact_heading') }}</h1>
            <p>{{ __('public.contact_description') }}</p>
        </div>
    </section>

    <!-- Contact Form -->

    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>{{ __('public.contact_form') }}</h2>
                <p>{{ __('public.send_message_prompt') }}</p>
            </div>

            <div class="form-container">
                @if (session('success'))
                    <div class="form-alert form-alert-success" role="status">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="form-alert form-alert-error" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="post">
                    @csrf
                    <div class="form-group">
                        <label for="name">{{ __('ui.name') }}</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="{{ __('public.your_name') }}" maxlength="255" required>
                    </div>

                    <div class="form-group">
                        <label for="email">{{ __('ui.email') }}</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="{{ __('public.your_email') }}" maxlength="255" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">{{ __('ui.phone') }}</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="{{ __('public.your_phone') }}" maxlength="30">
                    </div>

                    <div class="form-group">
                        <label for="subject">{{ __('ui.subject') }}</label>
                        <select id="subject" name="subject" required>
<option value="">{{ __('public.choose_subject') }}</option>
<option value="general" @selected(old('subject') === 'general')>{{ __('public.general_question') }}</option>
<option value="support" @selected(old('subject') === 'support')>{{ __('public.technical_support') }}</option>
<option value="billing" @selected(old('subject') === 'billing')>{{ __('public.billing_question') }}</option>
<option value="complaint" @selected(old('subject') === 'complaint')>{{ __('public.complaint') }}</option>
<option value="suggestion" @selected(old('subject') === 'suggestion')>{{ __('public.suggestion') }}</option>
</select>
                    </div>

                    <div class="form-group">
                        <label for="message">{{ __('ui.message') }}</label>
                        <textarea id="message" name="message" placeholder="{{ __('public.send_message_prompt') }}" maxlength="1900" required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">{{ __('public.send_message') }}</button>
                </form>
            </div>
        </div>
    </section>
    <!-- Contact Info -->

    <section class="customers-section">
        <div class="container">
            <div class="section-title">
                <h2>{{ __('public.contact_information') }}</h2>
                <p>{{ __('public.other_contact_methods') }}</p>
            </div>
            <div class="contact-info">
                <div class="contact-card">
                    <div class="contact-icon">📶</div>
                    <h3>{{ __('public.address') }}</h3>
                    <p>کابل، افغانستان</p>
                    <p>{{ __('public.awcc_system') }}</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon"><x-icon name="phone" /></div>
                    <h3>{{ __('public.telephone') }}</h3>
                    <p>0700123456</p>
                    <p>0700234567</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon"><x-icon name="mail" /></div>
                    <h3>{{ __('ui.email') }}</h3>
                    <p dir="ltr">info@awcc.af</p>
                    <p dir="ltr">support@awcc.af</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">⏰</div>
                    <h3>{{ __('public.working_hours') }}</h3>
                    <p>{{ __('public.saturday_thursday') }}</p>
                    <p>8:00 - 5:00</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
@endsection
