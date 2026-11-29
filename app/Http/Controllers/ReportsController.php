<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Simcard;
use App\Services\RtlPdfRenderer;
use App\Support\SimpleXlsx;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportsController extends Controller
{
    public function index(Request $request): Response
    {
        [$filters, $bills, $summary] = $this->buildReport($request);

        return response()->view('reports.index', [
            'filters' => $filters,
            'bills' => $bills,
            'summary' => $summary,
            'filterSummary' => $this->filterSummary($filters),
            'exportQuery' => array_filter($filters, fn (?string $value): bool => $value !== null && $value !== ''),
            'generatedAt' => now(),
        ]);
    }

    public function export(Request $request, string $format): Response|StreamedResponse
    {
        abort_unless(in_array($format, ['csv', 'xlsx', 'pdf'], true), 404);

        [$filters, $bills, $summary] = $this->buildReport($request);
        $generatedAt = now();
        $date = $generatedAt->toDateString();

        if ($format === 'pdf') {
            $totalBilledAmount = (float) $summary['total_billed_amount'];
            $collectionRate = $totalBilledAmount > 0
                ? round((float) $summary['paid_amount'] * 100 / $totalBilledAmount, 1)
                : null;

            $viewData = [
                'generatedAt' => $generatedAt,
                'filterSummary' => $this->filterSummary($filters),
                'systemTotals' => [
                    'customers' => Customer::count(),
                    'simcards' => Simcard::count(),
                    'services' => Service::count(),
                ],
                'summary' => $summary,
                'collectionRate' => $collectionRate,
                'statusSummary' => [
                    [
                        'status' => Billing::STATUS_PAID,
                        'count' => $summary['paid_bills'],
                        'amount' => $summary['paid_amount'],
                    ],
                    [
                        'status' => Billing::STATUS_PENDING,
                        'count' => $summary['pending_bills'],
                        'amount' => $summary['pending_amount'],
                    ],
                    [
                        'status' => Billing::STATUS_OVERDUE,
                        'count' => $summary['overdue_bills'],
                        'amount' => $summary['overdue_amount'],
                    ],
                ],
                'recentBills' => $bills->take(8),
            ];

            if (in_array(app()->getLocale(), ['ps', 'fa'], true)) {
                $pdf = app(RtlPdfRenderer::class)->render(view('reports.pdf', $viewData)->render());

                return response($pdf, 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => "attachment; filename=\"AWCC-Management-Report-{$date}.pdf\"",
                ]);
            }

            return Pdf::loadView('reports.pdf', $viewData)
                ->setOption('isRemoteEnabled', false)
                ->setPaper('a4', 'portrait')
                ->download("AWCC-Management-Report-{$date}.pdf");
        }

        $headings = [
            'Bill / Invoice ID',
            'Customer',
            'Customer Phone',
            'Bill Amount (AFN)',
            'Bill Date',
            'Due Date',
            'Payment Status',
        ];
        $rows = $bills->map(fn (Billing $bill): array => [
            $bill->id,
            $bill->customer?->name ?? $bill->customer_name,
            $bill->customer?->phone ?? '',
            (float) $bill->amount,
            $bill->created_at?->toDateString() ?? '',
            $bill->due_date?->toDateString() ?? '',
            $bill->status,
        ])->all();

        if ($format === 'csv') {
            $records = array_merge(
                [$headings],
                $rows,
                [
                    [''],
                    ['Report Summary'],
                    ['Total bills', $summary['total_bills']],
                    ['Total billed amount (AFN)', $summary['total_billed_amount']],
                    ['Paid bills', $summary['paid_bills']],
                    ['Paid amount (AFN)', $summary['paid_amount']],
                    ['Pending bills', $summary['pending_bills']],
                    ['Pending amount (AFN)', $summary['pending_amount']],
                    ['Overdue bills', $summary['overdue_bills']],
                    ['Overdue amount (AFN)', $summary['overdue_amount']],
                    ['Total collected revenue (AFN)', $summary['total_collected_revenue']],
                    ['Outstanding balance (AFN)', $summary['outstanding_balance']],
                    ['Applied filters', $this->filterSummary($filters)],
                ],
            );

            return new StreamedResponse(function () use ($records): void {
                $output = fopen('php://output', 'wb');
                if ($output === false) {
                    throw new RuntimeException('Unable to open the CSV output stream.');
                }

                try {
                    if (fwrite($output, "\xEF\xBB\xBF") === false) {
                        throw new RuntimeException('Unable to write the CSV encoding marker.');
                    }
                    foreach ($records as $row) {
                        if (fputcsv($output, array_map(self::safeCsvValue(...), $row)) === false) {
                            throw new RuntimeException('Unable to write a CSV report row.');
                        }
                    }
                } finally {
                    fclose($output);
                }
            }, 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"awcc-billing-report-{$date}.csv\"",
            ]);
        }

        $xlsxRows = array_merge(
            [$headings],
            $rows,
            [
                [''],
                ['Report Summary'],
                ['Total bills', $summary['total_bills']],
                ['Total billed amount (AFN)', (float) $summary['total_billed_amount']],
                ['Paid bills', $summary['paid_bills']],
                ['Paid amount (AFN)', (float) $summary['paid_amount']],
                ['Pending bills', $summary['pending_bills']],
                ['Pending amount (AFN)', (float) $summary['pending_amount']],
                ['Overdue bills', $summary['overdue_bills']],
                ['Overdue amount (AFN)', (float) $summary['overdue_amount']],
                ['Total collected revenue (AFN)', (float) $summary['total_collected_revenue']],
                ['Outstanding balance (AFN)', (float) $summary['outstanding_balance']],
                ['Applied filters'],
                ['Start date', $filters['start_date'] ?? 'All'],
                ['End date', $filters['end_date'] ?? 'All'],
                ['Payment status', $filters['status'] ?? 'All'],
                ['Customer search', $filters['customer'] ?? 'All'],
            ],
        );
        $xlsx = SimpleXlsx::fromRows($xlsxRows);

        return response($xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"awcc-billing-report-{$date}.xlsx\"",
        ]);
    }

    /**
     * @return array{array{start_date: ?string, end_date: ?string, status: ?string, customer: ?string}, Collection<int, Billing>, array<string, int|string>}
     */
    private function buildReport(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => [
                'nullable',
                'date_format:Y-m-d',
                Rule::when($request->filled('start_date'), ['after_or_equal:start_date']),
            ],
            'status' => ['nullable', Rule::in(Billing::STATUSES)],
            'customer' => ['nullable', 'string', 'max:100'],
        ]);
        $filters = [
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'status' => $validated['status'] ?? null,
            'customer' => isset($validated['customer']) ? trim($validated['customer']) : null,
        ];

        $query = $this->filteredBillingQuery($filters);
        $totals = (clone $query)
            ->reorder()
            ->selectRaw('COUNT(*) AS total_bills')
            ->selectRaw('COALESCE(SUM(amount), 0) AS total_billed_amount')
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS paid_bills',
                [Billing::STATUS_PAID],
            )
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status = ? THEN amount ELSE 0 END), 0) AS paid_amount',
                [Billing::STATUS_PAID],
            )
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS pending_bills',
                [Billing::STATUS_PENDING],
            )
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status = ? THEN amount ELSE 0 END), 0) AS pending_amount',
                [Billing::STATUS_PENDING],
            )
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS overdue_bills',
                [Billing::STATUS_OVERDUE],
            )
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status = ? THEN amount ELSE 0 END), 0) AS overdue_amount',
                [Billing::STATUS_OVERDUE],
            )
            ->first();

        $paidCents = self::toCents($totals->paid_amount);
        $pendingCents = self::toCents($totals->pending_amount);
        $overdueCents = self::toCents($totals->overdue_amount);
        $summary = [
            'total_bills' => (int) $totals->total_bills,
            'total_billed_amount' => self::fromCents(self::toCents($totals->total_billed_amount)),
            'paid_bills' => (int) $totals->paid_bills,
            'paid_amount' => self::fromCents($paidCents),
            'pending_bills' => (int) $totals->pending_bills,
            'pending_amount' => self::fromCents($pendingCents),
            'overdue_bills' => (int) $totals->overdue_bills,
            'overdue_amount' => self::fromCents($overdueCents),
            'total_collected_revenue' => self::fromCents($paidCents),
            'outstanding_balance' => self::fromCents($pendingCents + $overdueCents),
        ];
        $bills = $query
            ->with('customer')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return [$filters, $bills, $summary];
    }

    /**
     * @param  array{start_date: ?string, end_date: ?string, status: ?string, customer: ?string}  $filters
     * @return Builder<Billing>
     */
    private function filteredBillingQuery(array $filters): Builder
    {
        $query = Billing::query();
        if ($filters['start_date'] !== null) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }
        if ($filters['end_date'] !== null) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }
        if ($filters['status'] !== null) {
            $query->where('status', $filters['status']);
        }
        if ($filters['customer'] !== null && $filters['customer'] !== '') {
            $search = '%'.$filters['customer'].'%';
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('customer_name', 'like', $search)
                    ->orWhereHas('customer', function (Builder $customerQuery) use ($search): void {
                        $customerQuery->where('name', 'like', $search)
                            ->orWhere('phone', 'like', $search)
                            ->orWhere('email', 'like', $search);
                    });
            });
        }

        return $query;
    }

    /**
     * @param  array{start_date: ?string, end_date: ?string, status: ?string, customer: ?string}  $filters
     */
    private function filterSummary(array $filters): string
    {
        $labels = [
            'start_date' => __('ui.start_date'),
            'end_date' => __('ui.end_date'),
            'status' => __('ui.payment_status'),
            'customer' => __('ui.customer'),
        ];
        $applied = [];
        foreach ($labels as $key => $label) {
            if ($filters[$key] !== null && $filters[$key] !== '') {
                $value = $key === 'status' ? __('ui.'.strtolower($filters[$key])) : $filters[$key];
                $applied[] = "{$label}: {$value}";
            }
        }

        return $applied === [] ? 'None' : implode('; ', $applied);
    }

    private static function toCents(string|int|float|null $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    private static function fromCents(int $amount): string
    {
        return number_format($amount / 100, 2, '.', '');
    }

    private static function safeCsvValue(string|int|float|null $value): string|int|float|null
    {
        if (is_string($value) && preg_match('/^\s*[=+\-@\t\r]/', $value) === 1) {
            return "'".$value;
        }

        return $value;
    }
}
