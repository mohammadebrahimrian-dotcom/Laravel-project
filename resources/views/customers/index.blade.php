@extends('layouts.management')

@section('title', __('ui.customers').' | AWCC')
@section('page_heading', __('ui.customers'))
@section('topbar_title', __('ui.customers'))
@section('page_description', __('ui.customers_page_description'))

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ __('ui.customers') }}</span>
@endsection

@section('content')
    <div class="admin-page-actions">
        <a class="admin-button" href="{{ route('customers.create') }}">
            <x-icon name="plus" />
            {{ __('ui.add_customer_title') }}
        </a>
    </div>

    <section class="admin-stat-grid admin-record-summary" aria-label="{{ __('ui.customer_records') }}">
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <x-icon name="users" />
            </span>
            <div><p class="admin-stat-label">{{ __('ui.matching_customers') }}</p><p class="admin-stat-value">{{ number_format($customers->total()) }}</p></div>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon is-success" aria-hidden="true">
                <x-icon name="contact" />
            </span>
            <div><p class="admin-stat-label">{{ __('ui.on_this_page') }}</p><p class="admin-stat-value">{{ number_format($customers->count()) }}</p></div>
        </article>
    </section>

    <section class="admin-panel" aria-labelledby="customers-table-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="customers-table-heading">{{ __('ui.customer_directory') }}</h2>
                <p>{{ __('ui.customer_search_help') }}</p>
            </div>
        </div>

        @include('partials.table-tools', ['filters' => [], 'sorts' => ['id' => __('ui.id'), 'name' => __('ui.name'), 'phone' => __('ui.phone'), 'email' => __('ui.email'), 'created_at' => __('ui.created')]])

        @if ($customers->count() === 0)
            <div class="admin-empty-state">
                <span class="admin-empty-icon" aria-hidden="true">
                    <x-icon name="users" />
                </span>
                <h3>{{ __('ui.no_customers_found') }}</h3>
                <p>{{ __('ui.create_customer_hint') }}</p>
                <a class="admin-button" href="{{ route('customers.create') }}">{{ __('ui.add_customer_title') }}</a>
            </div>
        @else
            <div class="admin-table-wrap" role="region" aria-label="{{ __('ui.customer_record_region') }}" tabindex="0">
                <table class="admin-table admin-data-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('ui.id') }}</th>
                            <th scope="col">{{ __('ui.name') }}</th>
                            <th scope="col">{{ __('ui.phone') }}</th>
                            <th scope="col">{{ __('ui.email') }}</th>
                            <th scope="col">{{ __('ui.sim_cards_label') }}</th>
                            <th scope="col">{{ __('ui.bills') }}</th>
                            <th class="customer-actions-column" scope="col">{{ __('ui.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td><span class="admin-record-id">#{{ $customer['id'] }}</span></td>
                                <td><span class="admin-record-primary">{{ $customer['name'] }}</span></td>
                                <td>{{ $customer['phone'] }}</td>
                                <td>{{ $customer['email'] }}</td>
                                <td>{{ number_format($customer['simcards_count']) }}</td>
                                <td>{{ number_format($customer['billings_count']) }}</td>
                                <td class="customer-actions-cell">
                                    <div class="customer-actions">
                                        <a class="admin-button admin-button-view admin-button-compact" href="{{ route('customers.show', $customer['id']) }}">{{ __('ui.view') }}</a>
                                        <a class="admin-button admin-button-edit admin-button-compact" href="{{ route('customers.edit', $customer['id']) }}">{{ __('ui.edit') }}</a>
                                        <form action="{{ route('customers.destroy', $customer['id']) }}" method="POST" onsubmit="return confirm(@json(__('ui.confirm_delete_customer')))">
                                            @csrf
                                            @method('DELETE')
                                            <button class="admin-button admin-button-delete admin-button-compact" type="submit">{{ __('ui.delete') }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="table-pagination admin-table-pagination">{{ $customers->links() }}</div>
    </section>
@endsection
