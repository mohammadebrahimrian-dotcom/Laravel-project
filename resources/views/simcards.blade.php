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
                            <td>0700••••56</td>
                            <td>{{ __('ui.customer') }} 1</td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-01-15</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                        <tr>
                            <td>SIM002</td>
                            <td>0700••••67</td>
                            <td>{{ __('ui.customer') }} 2</td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-02-20</td>
                            <td>{{ __('public.premium') }}</td>
                        </tr>
                        <tr>
                            <td>SIM003</td>
                            <td>0700••••78</td>
                            <td>{{ __('ui.customer') }} 3</td>
                            <td><span class="simcard-status inactive">{{ __('public.inactive') }}</span></td>
                            <td>2026-1-10</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                        <tr>
                            <td>SIM004</td>
                            <td>0700••••89</td>
                            <td>{{ __('ui.customer') }} 4</td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-03-05</td>
                            <td>{{ __('public.premium') }}</td>
                        </tr>
                        <tr>
                            <td>SIM005</td>
                            <td>0700••••90</td>
                            <td>{{ __('ui.customer') }} 5</td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-01-28</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                        <tr>
                            <td>SIM006</td>
                            <td>0700••••01</td>
                            <td>{{ __('ui.customer') }} 6</td>
                            <td><span class="simcard-status inactive">{{ __('public.inactive') }}</span></td>
                            <td>2026-02-15</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                        <tr>
                            <td>SIM007</td>
                            <td>0700••••12</td>
                            <td>{{ __('ui.customer') }} 7</td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-04-10</td>
                            <td>{{ __('public.premium') }}</td>
                        </tr>
                        <tr>
                            <td>SIM008</td>
                            <td>0700••••23</td>
                            <td>{{ __('ui.customer') }} 8</td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-02-14</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                        <tr>
                            <td>SIM009</td>
                            <td>0700••••34</td>
                            <td>{{ __('ui.customer') }} 9</td>
                            <td><span class="simcard-status active">{{ __('public.active') }}</span></td>
                            <td>2026-03-22</td>
                            <td>{{ __('public.basic') }}</td>
                        </tr>
                        <tr>
                            <td>SIM010</td>
                            <td>0701••••45</td>
                            <td>{{ __('ui.customer') }} 10</td>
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
                    <div class="simcard-number">0700••••56</div>
                    <div class="simcard-owner">{{ __('ui.customer') }} 1</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status active">{{ __('public.active') }}</span>
                    </div>
                    <div class="simcard-number">0700••••67</div>
                    <div class="simcard-owner">{{ __('ui.customer') }} 2</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status inactive">{{ __('public.inactive') }}</span>
                    </div>
                    <div class="simcard-number">0700••••78</div>
                    <div class="simcard-owner">{{ __('ui.customer') }} 3</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status active">{{ __('public.active') }}</span>
                    </div>
                    <div class="simcard-number">0700••••89</div>
                    <div class="simcard-owner">{{ __('ui.customer') }} 4</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status active">{{ __('public.active') }}</span>
                    </div>
                    <div class="simcard-number">0700••••90</div>
                    <div class="simcard-owner">{{ __('ui.customer') }} 5</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status inactive">{{ __('public.inactive') }}</span>
                    </div>
                    <div class="simcard-number">0700••••01</div>
                    <div class="simcard-owner">{{ __('ui.customer') }} 6</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status active">{{ __('public.active') }}</span>
                    </div>
                    <div class="simcard-number">0700••••12</div>
                    <div class="simcard-owner">{{ __('ui.customer') }} 7</div>
                </div>

                <div class="simcard">
                    <div class="simcard-header">
                        <span class="simcard-icon"><x-icon name="sim-card" /></span>
                        <span class="simcard-status active">{{ __('public.active') }}</span>
                    </div>
                    <div class="simcard-number">0700••••23</div>
                    <div class="simcard-owner">{{ __('ui.customer') }} 8</div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer -->
@endsection
