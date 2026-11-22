
@extends('layouts.app')

@section('title', __('public.features_title'))

@push('styles')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')

<main id="main-content">

        <!-- Page Header -->
        <section class="page-header">
            <div class="container">
                <h1>{{ __('public.features_heading') }}</h1>
                <p>{{ __('public.features_description') }}</p>
            </div>
        </section>

        <!-- Features List -->
        <section class="features">
            <div class="container">
                <div class="features-list">
                    <div class="feature-detail">
                        <div class="feature-detail-icon"><x-icon name="users" /></div>
                        <h3>{{ __('public.customer_management') }}</h3>
                        <p>{{ __('public.feature_detail_description') }}</p>
                        <ul>
                            <li>{{ __('public.feature_customer_action_1') }}</li>
                            <li>{{ __('public.feature_customer_action_2') }}</li>
                            <li>{{ __('public.feature_customer_action_3') }}</li>
                            <li>{{ __('public.feature_customer_action_4') }}</li>
                            <li>{{ __('public.feature_customer_action_5') }}</li>
                        </ul>
                    </div>

                    <div class="feature-detail">
                        <div class="feature-detail-icon"><x-icon name="sim-card" /></div>
                        <h3>{{ __('public.sim_management') }}</h3>
                        <p>{{ __('public.feature_detail_description') }}</p>
                        <ul>
                            <li>{{ __('public.feature_sim_action_1') }}</li>
                            <li>{{ __('public.feature_sim_action_2') }}</li>
                            <li>{{ __('public.feature_sim_action_3') }}</li>
                            <li>{{ __('public.feature_sim_action_4') }}</li>
                            <li>{{ __('public.feature_sim_action_5') }}</li>
                        </ul>
                    </div>

                    <div class="feature-detail">
                        <div class="feature-detail-icon"><x-icon name="phone" /></div>
                        <h3>{{ __('public.request_tracking') }}</h3>
                        <p>{{ __('public.feature_detail_description') }}</p>
                        <ul>
                            <li>{{ __('public.feature_request_action_1') }}</li>
                            <li>{{ __('public.feature_request_action_2') }}</li>
                            <li>{{ __('public.feature_request_action_3') }}</li>
                            <li>{{ __('public.feature_request_action_4') }}</li>
                            <li>{{ __('public.feature_request_action_5') }}</li>
                        </ul>
                    </div>

                    <div class="feature-detail">
                        <div class="feature-detail-icon"><x-icon name="message-square" /></div>
                        <h3>{{ __('public.message_management') }}</h3>
                        <p>{{ __('public.feature_detail_description') }}</p>
                        <ul>
                            <li>{{ __('public.feature_message_action_1') }}</li>
                            <li>{{ __('public.feature_message_action_2') }}</li>
                            <li>{{ __('public.feature_message_action_3') }}</li>
                            <li>{{ __('public.feature_message_action_4') }}</li>
                            <li>{{ __('public.feature_message_action_5') }}</li>
                        </ul>
                    </div>

                    <div class="feature-detail">
                        <div class="feature-detail-icon"><x-icon name="globe" /></div>
                        <h3>{{ __('public.data_packages') }}</h3>
                        <p>{{ __('public.feature_detail_description') }}</p>
                        <ul>
                            <li>{{ __('public.feature_data_action_1') }}</li>
                            <li>{{ __('public.feature_data_action_2') }}</li>
                            <li>{{ __('public.feature_data_action_3') }}</li>
                            <li>{{ __('public.feature_data_action_4') }}</li>
                            <li>{{ __('public.feature_data_action_5') }}</li>
                        </ul>
                    </div>

                    <div class="feature-detail">
                        <div class="feature-detail-icon"><x-icon name="receipt" /></div>
                        <h3>{{ __('public.billing_system') }}</h3>
                        <p>{{ __('public.feature_detail_description') }}</p>
                        <ul>
                            <li>{{ __('public.feature_billing_action_1') }}</li>
                            <li>{{ __('public.feature_billing_action_2') }}</li>
                            <li>{{ __('public.feature_billing_action_3') }}</li>
                            <li>{{ __('public.feature_billing_action_4') }}</li>
                            <li>{{ __('public.feature_billing_action_5') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- System Modules Section -->
        <section class="modules-section">
            <div class="container">
                <div class="section-title">
                    <h2>{{ __('public.modules_heading') }}</h2>
                    <p>{{ __('public.main_system_parts') }}</p>
                </div>
                <div class="modules-grid">
                    <div class="module-card">
                        <div class="module-icon"><x-icon name="users" /></div>
                        <h3>{{ __('public.customer_module') }}</h3>
                    </div>
                    <div class="module-card">
                        <div class="module-icon"><x-icon name="sim-card" /></div>
                        <h3>{{ __('public.sim_module') }}</h3>
                    </div>
                    <div class="module-card">
                        <div class="module-icon"><x-icon name="phone" /></div>
                        <h3>{{ __('public.voice_module') }}</h3>
                    </div>
                    <div class="module-card">
                        <div class="module-icon"><x-icon name="message-square" /></div>
                        <h3>{{ __('public.message_module') }}</h3>
                    </div>
                    <div class="module-card">
                        <div class="module-icon"><x-icon name="globe" /></div>
                        <h3>{{ __('public.data_module') }}</h3>
                    </div>
                    <div class="module-card">
                        <div class="module-icon"><x-icon name="receipt" /></div>
                        <h3>{{ __('public.billing_module') }}</h3>
                    </div>
                </div>
            </div>
        </section>

        <!-- System Objectives Section -->
        <section class="objectives-section">
            <div class="container">
                <div class="section-title section-title-white">
                    <h2>{{ __('public.objectives_heading') }}</h2>
                    <p>{{ __('public.objectives_description') }}</p>
                </div>
                <div class="objectives-grid">
                    <div class="objective-card">
                        <div class="objective-icon"><x-icon name="monitor" /></div>
                        <h3>{{ __('public.service_automation') }}</h3>
                        <p>{{ __('public.service_automation_description') }}</p>
                    </div>
                    <div class="objective-card">
                        <div class="objective-icon"><x-icon name="user-check" /></div>
                        <h3>{{ __('public.customer_experience') }}</h3>
                        <p>{{ __('public.customer_experience_description') }}</p>
                    </div>
                    <div class="objective-card">
                        <div class="objective-icon"><x-icon name="chart-column" /></div>
                        <h3>{{ __('public.reporting_monitoring') }}</h3>
                        <p>{{ __('public.reporting_monitoring_description') }}</p>
                    </div>
                </div>
            </div>
        </section>
  

</main>

@endsection
