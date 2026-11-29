<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ps', 'fa'], true) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 28px 30px 34px;
        }

        body {
            color: #231F20;
            font-family: {{ in_array(app()->getLocale(), ['ps', 'fa'], true) ? 'xbriyaz' : '"DejaVu Sans", sans-serif' }};
            font-size: 9px;
            line-height: 1.45;
        }

        body[dir="rtl"] {
            direction: rtl;
            text-align: right;
        }

        body[dir="rtl"] .metrics td {
            border-left: 0;
            border-right: 3px solid #0068B7;
        }

        body[dir="rtl"] .metrics td.accent {
            border-right-color: #F58220;
        }

        body[dir="rtl"] .table th {
            text-align: right;
        }

        h1, h2, h3, p {
            margin: 0;
        }

        .report-header {
            background: #0068B7;
            border-bottom: 5px solid #F58220;
            color: #FFFFFF;
            padding: 18px 20px;
        }

        .brand {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 5px;
        }

        .report-header h1 {
            font-size: 19px;
            margin-bottom: 4px;
        }

        .report-header p {
            color: #FFFFFF;
            font-size: 8px;
        }

        .section-title {
            border-bottom: 1px solid #D9E2E9;
            color: #0068B7;
            font-size: 12px;
            margin: 17px 0 8px;
            padding-bottom: 5px;
        }

        .metrics {
            border-collapse: separate;
            border-spacing: 6px;
            margin: 0 -6px;
            width: 100%;
        }

        .metrics td {
            background: #F3F7FA;
            border-left: 3px solid #0068B7;
            padding: 8px 9px;
            vertical-align: top;
            width: 33.33%;
        }

        .metrics td.accent {
            border-left-color: #F58220;
        }

        .metric-label {
            color: #5D646A;
            display: block;
            font-size: 8px;
            margin-bottom: 3px;
        }

        .metric-value {
            color: #231F20;
            font-size: 13px;
            font-weight: bold;
        }

        .table {
            border-collapse: collapse;
            width: 100%;
        }

        .table th {
            background: #231F20;
            color: #FFFFFF;
            font-size: 8px;
            font-weight: bold;
            padding: 7px 6px;
            text-align: left;
        }

        .table td {
            border-bottom: 1px solid #D9E2E9;
            padding: 6px;
            vertical-align: top;
        }

        .table tbody tr:nth-child(even) {
            background: #F7F9FA;
        }

        .status-paid {
            color: #0068B7;
            font-weight: bold;
        }

        .status-pending {
            color: #F58220;
            font-weight: bold;
        }

        .status-overdue {
            color: #231F20;
            font-weight: bold;
        }

        .muted {
            color: #646B70;
        }

        .empty {
            color: #646B70;
            padding: 12px 6px !important;
            text-align: center;
        }

        .report-footer {
            border-top: 1px solid #D9E2E9;
            color: #646B70;
            font-size: 7px;
            margin-top: 18px;
            padding-top: 7px;
        }

        .page-break-avoid {
            page-break-inside: avoid;
        }
    </style>
</head>
<body dir="{{ in_array(app()->getLocale(), ['ps', 'fa'], true) ? 'rtl' : 'ltr' }}">
    <header class="report-header">
        <p class="brand">{{ __('ui.telecom_management_system') }}</p>
        <h1>{{ __('ui.management_report') }}</h1>
        <p>{{ __('ui.generated') }} {{ $generatedAt->translatedFormat('F j, Y · H:i') }} · {{ __('ui.applied_filters') }}: {{ $filterSummary }}</p>
    </header>

    <h2 class="section-title">{{ __('ui.system_overview') }}</h2>
    <table class="metrics page-break-avoid">
        <tbody>
            <tr>
                <td><span class="metric-label">{{ __('ui.total_customers') }}</span><strong class="metric-value">{{ number_format($systemTotals['customers']) }}</strong></td>
                <td><span class="metric-label">{{ __('ui.total_sim_cards') }}</span><strong class="metric-value">{{ number_format($systemTotals['simcards']) }}</strong></td>
                <td><span class="metric-label">{{ __('ui.total_services') }}</span><strong class="metric-value">{{ number_format($systemTotals['services']) }}</strong></td>
            </tr>
            <tr>
                <td><span class="metric-label">{{ __('ui.total_bills_label') }}</span><strong class="metric-value">{{ number_format($summary['total_bills']) }}</strong></td>
                <td><span class="metric-label">{{ __('ui.paid_bills_label') }}</span><strong class="metric-value">{{ number_format($summary['paid_bills']) }}</strong></td>
                <td><span class="metric-label">{{ __('ui.pending_bills_label') }}</span><strong class="metric-value">{{ number_format($summary['pending_bills']) }}</strong></td>
            </tr>
            <tr>
                <td class="accent"><span class="metric-label">{{ __('ui.overdue_bills_label') }}</span><strong class="metric-value">{{ number_format($summary['overdue_bills']) }}</strong></td>
                <td class="accent"><span class="metric-label">{{ __('ui.total_billed_amount') }}</span><strong class="metric-value">{{ number_format((float) $summary['total_billed_amount'], 2) }} AFN</strong></td>
                <td class="accent"><span class="metric-label">{{ __('ui.total_paid_amount') }}</span><strong class="metric-value">{{ number_format((float) $summary['paid_amount'], 2) }} AFN</strong></td>
            </tr>
            <tr>
                <td colspan="3"><span class="metric-label">{{ __('ui.collection_rate_label') }}</span><strong class="metric-value">{{ $collectionRate === null ? __('ui.not_available') : number_format($collectionRate, 1).'%' }}</strong></td>
            </tr>
        </tbody>
    </table>

    <h2 class="section-title">{{ __('ui.billing_status_summary') }}</h2>
    <table class="table page-break-avoid">
        <thead>
            <tr>
                <th scope="col">{{ __('ui.status') }}</th>
                <th scope="col">{{ __('ui.bills') }}</th>
                <th scope="col">{{ __('ui.amount_afn') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($statusSummary as $status)
                <tr>
                    <td class="status-{{ strtolower($status['status']) }}">{{ __('ui.'.strtolower($status['status'])) }}</td>
                    <td>{{ number_format($status['count']) }}</td>
                    <td>{{ number_format((float) $status['amount'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2 class="section-title">{{ __('ui.recent_billing_records') }}</h2>
    <p class="muted" style="margin-bottom: 7px;">{{ __('ui.showing_recent_records') }}</p>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">{{ __('ui.bill_id') }}</th>
                <th scope="col">{{ __('ui.customer') }}</th>
                <th scope="col">{{ __('ui.bill_date') }}</th>
                <th scope="col">{{ __('ui.due_date') }}</th>
                <th scope="col">{{ __('ui.amount_afn') }}</th>
                <th scope="col">{{ __('ui.status') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentBills as $bill)
                <tr>
                    <td>#{{ $bill->id }}</td>
                    <td dir="auto">{{ $bill->customer?->name ?? $bill->customer_name }}</td>
                    <td dir="ltr">{{ $bill->created_at?->format('Y-m-d') ?? '—' }}</td>
                    <td dir="ltr">{{ $bill->due_date?->format('Y-m-d') ?? '—' }}</td>
                    <td>{{ number_format((float) $bill->amount, 2) }}</td>
                    <td class="status-{{ strtolower($bill->status) }}">{{ __('ui.'.strtolower($bill->status)) }}</td>
                </tr>
            @empty
                <tr><td class="empty" colspan="6">{{ __('ui.no_bills_match') }}</td></tr>
            @endforelse
        </tbody>
    </table>

    <footer class="report-footer">
        {{ __('ui.report_management') }} · {{ __('ui.server_pdf_confidential') }} · {{ __('ui.generated') }} {{ $generatedAt->format('Y-m-d H:i') }}
    </footer>
</body>
</html>
