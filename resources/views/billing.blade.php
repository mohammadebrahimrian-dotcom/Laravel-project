@extends('layouts.app')

@section('title', __('public.billing_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')
<!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>{{ __('public.billing_heading') }}</h1>
            <p>{{ __('public.billing_description') }}</p>
        </div>
    </section>

    <!-- Billing Table -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>{{ __('public.billing_accounts') }}</h2>
                <p>{{ __('public.all_customer_bills') }}</p>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('public.account_id') }}</th>
                            <th>{{ __('public.customer_name') }}</th>
                            <th>{{ __('public.telephone') }}</th>
                            <th>{{ __('public.payment_amount') }}</th>
                            <th>{{ __('public.paid_amount') }}</th>
                            <th>{{ __('public.balance') }}</th>
                            <th>{{ __('public.status') }}</th>
                            <th>{{ __('public.date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>INV001</td>
                            <td>{{ __('ui.customer') }} 1</td>
                            <td>0700••••56</td>
                            <td>1,500 افغانی</td>
                            <td>1,500 افغانی</td>
                            <td>0 افغانی</td>
                            <td><span class="billing-status paid">{{ __('public.paid') }}</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV002</td>
                            <td>{{ __('ui.customer') }} 2</td>
                            <td>0700••••67</td>
                            <td>2,300 افغانی</td>
                            <td>0 افغانی</td>
                            <td>2,300 افغانی</td>
                            <td><span class="billing-status pending">{{ __('public.pending') }}</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV003</td>
                            <td>{{ __('ui.customer') }} 3</td>
                            <td>0700••••78</td>
                            <td>500 افغانی</td>
                            <td>0 افغانی</td>
                            <td>500 افغانی</td>
                            <td><span class="billing-status overdue">{{ __('public.overdue') }}</span></td>
<td>2026-03-15</td>
</tr>
<tr>
<td>INV004</td>
<td>{{ __('ui.customer') }} 4</td>
<td>0700••••89</td>
<td>3,200 افغانی</td>
<td>3,200 افغانی</td>
<td>0 افغانی</td>
<td><span class="billing-status paid">{{ __('public.paid') }}</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV005</td>
                            <td>{{ __('ui.customer') }} 5</td>
                            <td>0700••••90</td>
                            <td>1,800 افغانی</td>
                            <td>1,000 افغانی</td>
                            <td>800 افغانی</td>
                            <td><span class="billing-status pending">{{ __('public.pending') }}</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV006</td>
                            <td>{{ __('ui.customer') }} 6</td>
                            <td>0700••••01</td>
                            <td>0 افغانی</td>
                            <td>0 افغانی</td>
                            <td>0 افغانی</td>
                            <td><span class="billing-status paid">{{ __('public.paid') }}</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV007</td>
                            <td>{{ __('ui.customer') }} 7</td>
                            <td>0700••••12</td>
                            <td>4,500 افغانی</td>
                            <td>4,500 افغانی</td>
                            <td>0 افغانی</td>
                            <td><span class="billing-status paid">{{ __('public.paid') }}</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV008</td>
                            <td>{{ __('ui.customer') }} 8</td>
                            <td>0700••••23</td>
                            <td>2,100 افغانی</td>
                            <td>2,100 افغانی</td>
                            <td>0 افغانی</td>
                            <td><span class="billing-status paid">{{ __('public.paid') }}</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV009</td>
                            <td>{{ __('ui.customer') }} 9</td>
                            <td>0700••••34</td>
                            <td>1,600 افغانی</td>
                            <td>500 افغانی</td>
                            <td>1,100 افغانی</td>
                            <td><span class="billing-status pending">{{ __('public.pending') }}</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV010</td>
                            <td>{{ __('ui.customer') }} 10</td>
                            <td>0701••••45</td>
                            <td>0 افغانی</td>
                            <td>0 افغانی</td>
                            <td>0 افغانی</td>
                            <td><span class="billing-status paid">{{ __('public.paid') }}</span></td>
                            <td>2026-04-01</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Billing Cards -->
    <section class="billing-section">
        <div class="container">
            <div class="section-title">
                <h2>{{ __('public.billing_cards') }}</h2>
                <p>{{ __('public.billing_cards_description') }}</p>
            </div>

            <div class="billing-grid">
                <div class="billing-card">
                    <div class="billing-header">
                        <span class="billing-customer">{{ __('ui.customer') }} 1</span>
                        <span class="billing-status paid">{{ __('public.paid') }}</span>
                    </div>
                    <div class="billing-details">
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.payment_amount') }}</span>
                            <span class="billing-value amount">1,500 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.paid_amount') }}</span>
                            <span class="billing-value">1,500 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.balance') }}</span>
                            <span class="billing-value balance">0 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.date') }}</span>
                            <span class="billing-value">2026-04-01</span>
                        </div>
                    </div>
                </div>

                <div class="billing-card">
                    <div class="billing-header">
                        <span class="billing-customer">{{ __('ui.customer') }} 2</span>
                        <span class="billing-status pending">{{ __('public.pending') }}</span>
                    </div>
                    <div class="billing-details">
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.payment_amount') }}</span>
                            <span class="billing-value amount">2,300 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.paid_amount') }}</span>
                            <span class="billing-value">0 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.balance') }}</span>
                            <span class="billing-value balance">2,300 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.date') }}</span>
                            <span class="billing-value">2026-04-01</span>
                        </div>
                    </div>
                </div>

                <div class="billing-card">
                    <div class="billing-header">
                        <span class="billing-customer">{{ __('ui.customer') }} 3</span>
                        <span class="billing-status overdue">{{ __('public.overdue') }}</span>
                    </div>
                    <div class="billing-details">
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.payment_amount') }}</span>
                            <span class="billing-value amount">500 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.paid_amount') }}</span>
                            <span class="billing-value">0 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.balance') }}</span>
                            <span class="billing-value balance">500 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.date') }}</span>
                            <span class="billing-value">2026-03-15</span>
                        </div>
                    </div>
                </div>

                <div class="billing-card">
                    <div class="billing-header">
                        <span class="billing-customer">{{ __('ui.customer') }} 4</span>
                        <span class="billing-status paid">{{ __('public.paid') }}</span>
                    </div>
                    <div class="billing-details">
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.payment_amount') }}</span>
                            <span class="billing-value amount">3,200 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.paid_amount') }}</span>
                            <span class="billing-value">3,200 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.balance') }}</span>
                            <span class="billing-value balance">0 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.date') }}</span>
                            <span class="billing-value">2026-04-01</span>
                        </div>
                    </div>
                </div>

                <div class="billing-card">
                    <div class="billing-header">
                        <span class="billing-customer">{{ __('ui.customer') }} 5</span>
                        <span class="billing-status pending">{{ __('public.pending') }}</span>
                    </div>
                    <div class="billing-details">
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.payment_amount') }}</span>
                            <span class="billing-value amount">1,800 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.paid_amount') }}</span>
                            <span class="billing-value">1,000 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.balance') }}</span>
                            <span class="billing-value balance">800 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.date') }}</span>
                            <span class="billing-value">2026-04-01</span>
                        </div>
                    </div>
                </div>

                <div class="billing-card">
                    <div class="billing-header">
                        <span class="billing-customer">{{ __('ui.customer') }} 6</span>
                        <span class="billing-status paid">{{ __('public.paid') }}</span>
                    </div>
                    <div class="billing-details">
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.payment_amount') }}</span>
                            <span class="billing-value amount">4,500 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.paid_amount') }}</span>
                            <span class="billing-value">4,500 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.balance') }}</span>
                            <span class="billing-value balance">0 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">{{ __('public.date') }}</span>
                            <span class="billing-value">2026-04-01</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
@endsection
