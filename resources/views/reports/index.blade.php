@extends('layouts.management')

@section('title', __('ui.reports_title').' | AWCC')
@section('page_heading', __('ui.reports_title'))
@section('topbar_title', __('ui.reports'))
@section('page_description', __('ui.reports_description'))

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ __('ui.reports_title') }}</span>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/reports.css') }}">
@endpush

@section('content')
    <section class="report-actions" aria-label="{{ __('ui.report_actions') }}">
        <button class="admin-button" type="button" data-print-report aria-label="{{ __('ui.print_save_pdf') }}">
            {{ __('ui.print_save_pdf') }}
        </button>
        <a class="admin-button admin-button-cancel" href="{{ route('manage.reports.export', ['format' => 'csv'] + $exportQuery) }}">
            {{ __('ui.export_csv') }}
        </a>
        <a class="admin-button admin-button-cancel" href="{{ route('manage.reports.export', ['format' => 'xlsx'] + $exportQuery) }}">
            {{ __('ui.export_excel') }}
        </a>
        <a class="admin-button" href="{{ route('manage.reports.export', ['format' => 'pdf'] + $exportQuery) }}" aria-label="Download PDF billing report">
            {{ __('ui.download_pdf') }}
        </a>
    </section>

    <section class="report-filter-panel admin-panel" aria-labelledby="report-filters-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="report-filters-heading">{{ __('ui.filter_report') }}</h2>
                <p>{{ __('ui.bill_date_filter_hint') }}</p>
            </div>
        </div>
        <form class="report-filters" method="GET" action="{{ route('manage.reports') }}">
            <div class="admin-form-field">
                <label for="report-start-date">{{ __('ui.start_date') }}</label>
                <input id="report-start-date" type="date" name="start_date" value="{{ old('start_date', $filters['start_date']) }}">
                @error('start_date')<span class="admin-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="admin-form-field">
                <label for="report-end-date">{{ __('ui.end_date') }}</label>
                <input id="report-end-date" type="date" name="end_date" value="{{ old('end_date', $filters['end_date']) }}">
                @error('end_date')<span class="admin-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="admin-form-field">
                <label for="report-status">{{ __('ui.payment_status') }}</label>
                <select id="report-status" name="status">
                    <option value="">{{ __('ui.all_statuses') }}</option>
                    @foreach (\App\Models\Billing::STATUSES as $status)
                        <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ __('ui.'.strtolower($status)) }}</option>
                    @endforeach
                </select>
                @error('status')<span class="admin-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="admin-form-field">
                <label for="report-customer">{{ __('ui.customer_search') }}</label>
                <input id="report-customer" type="search" name="customer" maxlength="100" value="{{ old('customer', $filters['customer']) }}" placeholder="{{ __('ui.name_phone_email') }}">
                @error('customer')<span class="admin-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="report-filter-actions">
                <button class="admin-button" type="submit">{{ __('ui.apply_filters') }}</button>
                <a class="admin-button admin-button-cancel" href="{{ route('manage.reports') }}">{{ __('ui.reset_filters') }}</a>
            </div>
        </form>
    </section>

    <section class="report-output" id="printable-report" aria-labelledby="print-report-title">
        <header class="report-print-heading">
            <div class="report-wordmark" aria-label="AWCC">
                <span>AWCC</span>
            </div>
            <div class="report-print-title">
                <h2 id="print-report-title">{{ __('ui.billing_report') }}</h2>
                <p>
                    {{ __('ui.bill_date_range') }}:
                    @if ($filters['start_date'] || $filters['end_date'])
                        {{ __('ui.from') }} {{ $filters['start_date'] ?? __('ui.beginning') }} {{ __('ui.through') }} {{ $filters['end_date'] ?? __('ui.no_end_date') }}
                    @else
                        {{ __('ui.all_dates') }}
                    @endif
                </p>
                <p>{{ __('ui.applied_filters') }}: {{ $filterSummary }}</p>
            </div>
            <p class="report-generated-at">Generated {{ $generatedAt->format('M j, Y H:i') }}</p>
        </header>

        <section class="report-summary-grid" aria-label="{{ __('ui.billing_summary') }}">
            <article class="report-summary-card">
                <span>{{ __('ui.total_bills_label') }}</span>
                <strong>{{ number_format($summary['total_bills']) }}</strong>
                <small>{{ __('ui.total_billed_amount') }}: {{ number_format((float) $summary['total_billed_amount'], 2) }} AFN</small>
            </article>
            <article class="report-summary-card is-paid">
                <span>{{ __('ui.paid_bills_label') }}</span>
                <strong>{{ number_format($summary['paid_bills']) }}</strong>
                <small>{{ __('ui.paid_amount') }}: {{ number_format((float) $summary['paid_amount'], 2) }} AFN</small>
            </article>
            <article class="report-summary-card is-pending">
                <span>{{ __('ui.pending_bills_label') }}</span>
                <strong>{{ number_format($summary['pending_bills']) }}</strong>
                <small>{{ __('ui.pending_amount') }}: {{ number_format((float) $summary['pending_amount'], 2) }} AFN</small>
            </article>
            <article class="report-summary-card is-overdue">
                <span>{{ __('ui.overdue_bills_label') }}</span>
                <strong>{{ number_format($summary['overdue_bills']) }}</strong>
                <small>{{ __('ui.overdue_amount') }}: {{ number_format((float) $summary['overdue_amount'], 2) }} AFN</small>
            </article>
            <article class="report-summary-card is-collected">
                <span>{{ __('ui.total_collected_revenue') }}</span>
                <strong>{{ number_format((float) $summary['total_collected_revenue'], 2) }} AFN</strong>
                <small>{{ __('ui.paid_bills_only') }}</small>
            </article>
            <article class="report-summary-card is-outstanding">
                <span>{{ __('ui.outstanding_balance') }}</span>
                <strong>{{ number_format((float) $summary['outstanding_balance'], 2) }} AFN</strong>
                <small>{{ __('ui.pending_overdue_amounts') }}</small>
            </article>
        </section>

        <div class="report-table-heading">
            <div>
                <h3>{{ __('ui.billing_details') }}</h3>
                <p>{{ __('ui.bill_matches', ['count' => number_format($bills->count())]) }}</p>
            </div>
            <span class="report-currency-note">{{ __('ui.amounts_in_afn') }}</span>
        </div>
        <div class="report-table-wrap">
            <table class="admin-table report-table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('ui.bill_id_invoice') }}</th>
                        <th scope="col">{{ __('ui.customer') }}</th>
                        <th scope="col">{{ __('ui.customer_phone') }}</th>
                        <th scope="col">{{ __('ui.bill_amount') }}</th>
                        <th scope="col">{{ __('ui.bill_date') }}</th>
                        <th scope="col">{{ __('ui.due_date') }}</th>
                        <th scope="col">{{ __('ui.payment_status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bills as $bill)
                        <tr>
                            <td>#{{ $bill->id }}</td>
                            <td dir="auto">{{ $bill->customer?->name ?? $bill->customer_name }}</td>
                            <td>{{ $bill->customer?->phone ?? '—' }}</td>
                            <td>{{ number_format((float) $bill->amount, 2) }} AFN</td>
                            <td>{{ $bill->created_at?->format('Y-m-d') ?? '—' }}</td>
                            <td>{{ $bill->due_date?->format('Y-m-d') ?? '—' }}</td>
                            <td><span class="admin-status-badge admin-status-{{ strtolower($bill->status) }}">{{ __('ui.'.strtolower($bill->status)) }}</span></td>
                        </tr>
                    @empty
                        <tr><td class="admin-table-empty" colspan="7">{{ __('ui.no_matching_records') }}</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th scope="row" colspan="3">{{ __('ui.grand_total') }}</th>
                        <td>{{ number_format((float) $summary['total_billed_amount'], 2) }} AFN</td>
                        <td colspan="3">{{ __('ui.bill_count', ['count' => number_format($summary['total_bills'])]) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <footer class="report-print-footer">
            <span>{{ __('ui.report_management') }} · {{ __('ui.billing_report') }}</span>
            <span>Generated {{ $generatedAt->format('M j, Y H:i') }}</span>
        </footer>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/reports.js') }}" defer></script>
@endpush
