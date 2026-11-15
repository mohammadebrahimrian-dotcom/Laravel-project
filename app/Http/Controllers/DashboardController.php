<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Simcard;
use App\Models\User;
use App\Support\SimplePdf;
use App\Support\SimpleXlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $statistics = [
            'customers' => Customer::count(),
            'simcards' => Simcard::count(),
            'pending_bills' => Billing::where('status', 'Pending')->count(),
            'revenue' => Billing::where('status', 'Paid')->sum('amount'),
            'users' => User::count(),
            'services' => Service::count(),
            'new_messages' => ContactMessage::where('status', 'New')->count(),
        ];

        $monthlyBills = collect(range(5, 0))->map(function (int $monthsAgo): array {
            $month = now()->startOfMonth()->subMonths($monthsAgo);

            return [
                'label' => $month->format('M'),
                'total' => (int) Billing::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ];
        });
        $maxMonthlyBills = max(1, (int) $monthlyBills->max('total'));
        $recentBills = Billing::with('customer')->latest()->limit(8)->get();

        return view('manage.dashboard', compact('statistics', 'monthlyBills', 'maxMonthlyBills', 'recentBills'));
    }

    public function export(string $format)
    {
        abort_unless(in_array($format, ['csv', 'xlsx', 'pdf'], true), 404);

        $bills = Billing::query()->with('customer')->orderBy('id')->get();
        $rows = $bills->map(fn (Billing $bill): array => [
            $bill->id,
            $bill->customer_name,
            number_format((float) $bill->amount, 2, '.', ''),
            $bill->status,
            $bill->due_date?->toDateString() ?? '',
        ])->all();
        $headings = ['Bill ID', 'Customer', 'Amount (AFN)', 'Status', 'Due Date'];
        $date = now()->toDateString();

        if ($format === 'csv') {
            return new StreamedResponse(function () use ($headings, $rows): void {
                $output = fopen('php://output', 'wb');
                if ($output === false) {
                    throw new \RuntimeException('Unable to open export output stream.');
                }

                fwrite($output, "\xEF\xBB\xBF");
                fputcsv($output, $headings);
                foreach ($rows as $row) {
                    fputcsv($output, array_map(self::safeCsvValue(...), $row));
                }
                fclose($output);
            }, 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"awcc-billing-{$date}.csv\"",
            ]);
        }

        if ($format === 'xlsx') {
            $xlsx = SimpleXlsx::fromRows(array_merge([$headings], $rows));

            return response($xlsx, 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => "attachment; filename=\"awcc-billing-{$date}.xlsx\"",
            ]);
        }

        $pdf = SimplePdf::fromLines(array_merge(
            ["AWCC Billing Report - {$date}", implode(' | ', $headings)],
            array_map(static fn (array $row): string => implode(' | ', $row), $rows),
        ));

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"awcc-billing-{$date}.pdf\"",
        ]);
    }

    private static function safeCsvValue(string|int|float|null $value): string|int|float|null
    {
        if (is_string($value) && preg_match('/^\s*[=+\-@\t\r]/', $value) === 1) {
            return "'".$value;
        }

        return $value;
    }
}
