<?php

namespace App\Jobs;

use App\Models\AutomationAuditLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\File;
use RuntimeException;

class GenerateLifecycleAuditReport implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function handle(): void
    {
        $directory = storage_path('app/reports');
        File::ensureDirectoryExists($directory);
        $path = $directory.'/lifecycle-audit-'.today()->toDateString().'.csv';
        $temporaryPath = $path.'.tmp';
        $stream = fopen($temporaryPath, 'wb');
        if ($stream === false) {
            throw new RuntimeException('Unable to create the lifecycle audit report.');
        }

        try {
            if (fputcsv($stream, ['ID', 'Category', 'Event', 'Mode', 'Source', 'Subject', 'Occurred At']) === false) {
                throw new RuntimeException('Unable to write lifecycle audit report headings.');
            }

            AutomationAuditLog::query()
                ->whereDate('occurred_at', today())
                ->orderBy('id')
                ->each(function (AutomationAuditLog $log) use ($stream): void {
                    if (fputcsv($stream, [
                        $log->id,
                        $log->category,
                        $log->event_type,
                        $log->mode,
                        $log->source,
                        $log->subject_type.':'.$log->subject_id,
                        $log->occurred_at?->toIso8601String(),
                    ]) === false) {
                        throw new RuntimeException("Unable to write lifecycle audit record {$log->id}.");
                    }
                });
        } finally {
            fclose($stream);
        }

        if (! rename($temporaryPath, $path)) {
            @unlink($temporaryPath);
            throw new RuntimeException('Unable to finalize the lifecycle audit report.');
        }
    }
}
