@extends('layouts.management')

@section('title', __('ui.billing').' | AWCC')
@section('page_heading', __('ui.billing'))
@section('topbar_title', __('ui.billing'))
@section('page_description', __('ui.billing_page_description'))

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ __('ui.billing') }}</span>
@endsection

@section('content')
    <div class="admin-page-actions">
        <a class="admin-button" href="{{ route('billing.create') }}">
            <x-icon name="plus" />
            {{ __('ui.create_bill') }}
        </a>
    </div>

    <section class="admin-stat-grid admin-billing-summary" aria-label="{{ __('ui.billing_summary') }}">
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <x-icon name="receipt" />
            </span>
            <div>
                <p class="admin-stat-label">{{ __('ui.bills_matching_filters') }}</p>
                <p class="admin-stat-value">{{ number_format($bills->total()) }}</p>
            </div>
        </article>
    </section>

    <section class="admin-panel" aria-labelledby="billing-table-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="billing-table-heading">{{ __('ui.billing_records') }}</h2>
                <p>{{ __('ui.refine_billing_list') }}</p>
            </div>
        </div>

        @include('partials.table-tools', ['filters' => ['status' => \App\Models\Billing::STATUSES], 'dateFilters' => ['due_from' => __('ui.due_from'), 'due_to' => __('ui.due_to')], 'sorts' => ['id' => __('ui.id'), 'customer_name' => __('ui.customer'), 'amount' => __('ui.amount'), 'status' => __('ui.status'), 'due_date' => __('ui.due_date'), 'created_at' => __('ui.created')]])

        @if ($bills->count() === 0)
            <div class="admin-empty-state">
                <span class="admin-empty-icon" aria-hidden="true">
                    <x-icon name="receipt" />
                </span>
                <h3>{{ __('ui.no_billing_records_found') }}</h3>
                <p>{{ __('ui.try_adjusting_filters') }}</p>
                <a class="admin-button" href="{{ route('billing.create') }}">{{ __('ui.create_bill') }}</a>
            </div>
        @else
            <div class="admin-table-wrap" role="region" aria-label="{{ __('ui.billing_record_region') }}" tabindex="0">
                <table class="admin-table admin-data-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('ui.billing_id') }}</th>
                            <th scope="col">{{ __('ui.customer') }}</th>
                            <th scope="col">{{ __('ui.amount') }}</th>
                            <th scope="col">{{ __('ui.due_date') }}</th>
                            <th scope="col">{{ __('ui.status') }}</th>
                            <th class="admin-actions-column" scope="col">{{ __('ui.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bills as $bill)
                            <tr>
                                <td><span class="admin-record-id">#{{ $bill['id'] }}</span></td>
                                <td><span class="admin-record-primary">{{ $bill['customer_name'] }}</span></td>
                                <td class="admin-currency-value">{{ number_format((float) $bill['amount'], 2) }} AFN</td>
                                <td dir="ltr">{{ $bill->due_date?->format('Y-m-d') ?? __('ui.not_scheduled_value') }}</td>
                                <td><span class="admin-status-badge admin-status-{{ strtolower($bill['status']) }}">{{ __('ui.'.strtolower($bill['status'])) }}</span></td>
                                <td class="admin-actions-cell">
                                    <div class="admin-row-actions">
                                        <a class="admin-button admin-button-view admin-button-compact" href="{{ route('billing.show', $bill['id']) }}">{{ __('ui.view') }}</a>
                                        <a class="admin-button admin-button-edit admin-button-compact" href="{{ route('billing.edit', $bill['id']) }}">{{ __('ui.edit') }}</a>
                                        <form action="{{ route('billing.destroy', $bill['id']) }}" method="POST" onsubmit="return confirm(@json(__('ui.confirm_delete_bill')))">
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

        <div class="table-pagination admin-table-pagination">{{ $bills->links() }}</div>
    </section>
@endsection
