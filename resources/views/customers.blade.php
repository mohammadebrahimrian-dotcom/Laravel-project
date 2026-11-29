@extends('layouts.app')

@section('title', __('public.customers_page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')
<!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>{{ __('public.customers_page_heading') }}</h1>
            <p>{{ __('public.customers_page_description') }}</p>
        </div>
    </section>
    <!-- Customers Table -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>{{ __('public.customers_list') }}</h2>
                <p>{{ __('public.customers_details') }}</p>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('public.id') }}</th>
                            <th>{{ __('ui.name') }}</th>
                            <th>{{ __('ui.phone') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            <tr>
                                <td>CUST-{{ str_pad((string) (($customers->currentPage() - 1) * $customers->perPage() + $loop->iteration), 3, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $customer->maskedName() }}</td>
                                <td>{{ $customer->maskedPhone() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">{{ __('public.no_customers') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $customers->links() }}
        </div>
    </section>
    <!-- Footer -->
@endsection
