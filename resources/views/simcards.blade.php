@extends('layouts.app')

@section('title', __('public.sim_cards_page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')
<!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>{{ __('public.sim_cards_page_heading') }}</h1>
            <p>{{ __('public.sim_cards_page_description') }}</p>
        </div>
    </section>
    <!-- SIM Cards Table -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>{{ __('public.sim_cards_list') }}</h2>
                <p>{{ __('public.sim_cards_details') }}</p>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('public.id') }}</th>
                            <th>{{ __('public.sim_number') }}</th>
                            <th>{{ __('public.owner_name') }}</th>
                            <th>{{ __('public.status') }}</th>
                            <th>{{ __('public.registered_date') }}</th>
                            <th>{{ __('public.package') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>SIM001</td>
                            <td>0700123456</td>
                            <td>احمد خان</td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-01-15</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                        <tr>
                            <td>SIM002</td>
                            <td>0700234567</td>
                            <td> محمدی</td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-02-20</td>
                            <td>{{ __('public.premium') }}</td>
                        </tr>
                        <tr>
                            <td>SIM003</td>
                            <td>0700345678</td>
                            <td>محمد علی</td>
                            <td><span class="simcard-status inactive">{{ __('public.inactive') }}</span></td>
                            <td>2026-1-10</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                        <tr>
                            <td>SIM004</td>
                            <td>0700456789</td>
                            <td> احمد</td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-03-05</td>
                            <td>{{ __('public.premium') }}</td>
                        </tr>
                        <tr>
                            <td>SIM005</td>
                            <td>0700567890</td>
                            <td>عبدالله </td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-01-28</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                        <tr>
                            <td>SIM006</td>
                            <td>0700678901</td>
                            <td> کریم</td>
                            <td><span class="simcard-status inactive">{{ __('public.inactive') }}</span></td>
                            <td>2026-02-15</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                        <tr>
                            <td>SIM007</td>
                            <td>0700789012</td>
                            <td> فاروق</td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-04-10</td>
                            <td>{{ __('public.premium') }}</td>
                        </tr>
                        <tr>
                            <td>SIM008</td>
                            <td>0700890123</td>
                            <td> حسن</td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-02-14</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                        <tr>
                            <td>SIM009</td>
                            <td>0700901234</td>
                            <td>یوسف </td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-03-22</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                        <tr>
                            <td>SIM010</td>
                            <td>0701012345</td>
                            <td> احمد</td>
                            <td><span class="simcard-status inactive">{{ __('public.inactive') }}</span></td>
                            <td>2026-1-01</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    <!-- SIM Cards Grid -->
    <section class="simcards-section">
        <div class="container">
            <div class="section-title">
                <h2>{{ __('public.sim_cards_grid') }}</h2>
                <p>{{ __('public.sim_cards_grid_description') }}</p>
            </div>

            <div class="simcards-grid">
                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status active">{{ __('public.active') }}</span>
                    </div>
                    <div class="simcard-number">0700123456</div>
                    <div class="simcard-owner">احمد خان</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status active">{{ __('public.active') }}</span>
                    </div>
                    <div class="simcard-number">0700234567</div>
                    <div class="simcard-owner"> محمدی</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status inactive">{{ __('public.inactive') }}</span>
                    </div>
                    <div class="simcard-number">0700345678</div>
                    <div class="simcard-owner">محمد علی</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status active">{{ __('public.active') }}</span>
                    </div>
                    <div class="simcard-number">0700456789</div>
                    <div class="simcard-owner"> احمد</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status active">{{ __('public.active') }}</span>
                    </div>
                    <div class="simcard-number">0700567890</div>
                    <div class="simcard-owner">عبدالله </div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status inactive">{{ __('public.inactive') }}</span>
                    </div>
                    <div class="simcard-number">0700678901</div>
                    <div class="simcard-owner"> کریم</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status active">{{ __('public.active') }}</span>
                    </div>
                    <div class="simcard-number">0700789012</div>
                    <div class="simcard-owner"> فاروق</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status active">{{ __('public.active') }}</span>
                    </div>
                    <div class="simcard-number">0700890123</div>
                    <div class="simcard-owner"> حسن</div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer -->
@endsection
