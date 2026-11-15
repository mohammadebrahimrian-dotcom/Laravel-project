<?php

namespace App\Jobs;

use App\Models\Billing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\File;

class GenerateDailyBillingReport implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $directory = storage_path('app/reports');
        File::ensureDirectoryExists($directory);

        $path = $directory.'/billing-'.now()->toDateString().'.csv';
        $stream = fopen($path, 'wb');
        if ($stream === false) {
            throw new \RuntimeException('Unable to create the daily billing report.');
        }

        try {
            if (fputcsv($stream, ['Bill ID', 'Customer', 'Amount (AFN)', 'Status', 'Due Date']) === false) {
                throw new \RuntimeException('Unable to write the daily billing report headings.');
            }
            Billing::query()
                ->orderBy('id')
                ->each(function (Billing $bill) use ($stream): void {
                    $written = fputcsv($stream, [
                        $bill->id,
                        $bill->customer_name,
                        $bill->amount,
                        $bill->status,
                        $bill->due_date?->toDateString(),
                    ]);
                    if ($written === false) {
                        throw new \RuntimeException("Unable to write bill {$bill->id} to the daily report.");
                    }
                });
        } finally {
            fclose($stream);
        }
    }
}
