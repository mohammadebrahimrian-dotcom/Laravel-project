<?php

namespace App\Services;

use Illuminate\Console\Scheduling\Event;
use Illuminate\Contracts\Queue\Job;
use Illuminate\Support\Carbon;
use RuntimeException;
use Throwable;

class AutomationExecutionStore
{
    /** @var array<int, Carbon> */
    private array $startedAt = [];

    /** @var array<int, true> */
    private array $finalized = [];

    /** @var array<string, Carbon> */
    private array $queueStartedAt = [];

    public function starting(Event $task): void
    {
        $this->startedAt[spl_object_id($task)] = now();
    }

    public function finished(Event $task, float $runtime): void
    {
        $id = spl_object_id($task);
        $status = (int) ($task->exitCode ?? 0) === 0 ? 'success' : 'failure';

        $this->append($task, $status, $runtime, $status === 'failure' ? "Exit code {$task->exitCode}" : null);
        $this->finalized[$id] = true;
        unset($this->startedAt[$id]);
    }

    public function failed(Event $task, Throwable $exception): void
    {
        $id = spl_object_id($task);
        if (isset($this->finalized[$id])) {
            return;
        }

        $startedAt = $this->startedAt[$id] ?? now();
        $this->append($task, 'failure', max(0, $startedAt->diffInMilliseconds(now()) / 1000), $exception->getMessage());
        $this->finalized[$id] = true;
        unset($this->startedAt[$id]);
    }

    public function queueStarting(Job $job): void
    {
        $this->queueStartedAt[$this->queueKey($job)] = now();
    }

    public function queueFinished(Job $job, string $connection, ?float $durationMilliseconds): void
    {
        $key = $this->queueKey($job);
        $startedAt = $this->queueStartedAt[$key] ?? now();
        $this->write([
            'task' => 'queue:'.$job->resolveName(),
            'scheduled_expression' => null,
            'started_at' => $startedAt->toIso8601String(),
            'finished_at' => now()->toIso8601String(),
            'status' => 'success',
            'runtime_seconds' => round(($durationMilliseconds ?? 0) / 1000, 2),
            'processed_count' => 1,
            'output' => null,
            'error' => null,
            'source' => 'queue_worker',
            'connection' => $connection,
            'queue' => $job->getQueue(),
            'job_id' => $job->getJobId(),
            'attempt' => $job->attempts(),
        ]);
        unset($this->queueStartedAt[$key]);
    }

    public function queueFailed(Job $job, string $connection, Throwable $exception): void
    {
        $key = $this->queueKey($job);
        $startedAt = $this->queueStartedAt[$key] ?? now();
        $this->write([
            'task' => 'queue:'.$job->resolveName(),
            'scheduled_expression' => null,
            'started_at' => $startedAt->toIso8601String(),
            'finished_at' => now()->toIso8601String(),
            'status' => 'failure',
            'runtime_seconds' => round($startedAt->diffInMilliseconds(now()) / 1000, 2),
            'processed_count' => 0,
            'output' => null,
            'error' => mb_substr($exception->getMessage(), 0, 500),
            'source' => 'queue_worker',
            'connection' => $connection,
            'queue' => $job->getQueue(),
            'job_id' => $job->getJobId(),
            'attempt' => $job->attempts(),
        ]);
        unset($this->queueStartedAt[$key]);
    }

    /** @return array<int, array<string, mixed>> */
    public function recent(int $limit = 30): array
    {
        $path = $this->path();
        if (! is_file($path)) {
            return [];
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return [];
        }

        $records = [];
        foreach (array_reverse($lines) as $line) {
            $record = json_decode($line, true);
            if (is_array($record)) {
                $records[] = $record;
            }
            if (count($records) >= $limit) {
                break;
            }
        }

        return $records;
    }

    private function append(Event $task, string $status, float $runtime, ?string $error): void
    {
        $output = $this->output($task);
        $record = [
            'task' => $task->getSummaryForDisplay(),
            'scheduled_expression' => $task->getExpression(),
            'started_at' => ($this->startedAt[spl_object_id($task)] ?? now())->toIso8601String(),
            'finished_at' => now()->toIso8601String(),
            'status' => $status,
            'runtime_seconds' => round($runtime, 2),
            'processed_count' => $this->processedCount($output),
            'output' => $output === '' ? null : mb_substr($output, 0, 1000),
            'error' => $error === null ? null : mb_substr($error, 0, 500),
            'source' => 'laravel_scheduler',
        ];

        $this->write($record);
    }

    /** @param array<string, mixed> $record */
    private function write(array $record): void
    {
        $path = $this->path();
        $directory = dirname($path);
        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException("Unable to create automation log directory [{$directory}].");
        }

        $handle = fopen($path, 'ab');
        if ($handle === false) {
            throw new RuntimeException("Unable to open automation execution log [{$path}].");
        }

        try {
            if (! flock($handle, LOCK_EX)) {
                throw new RuntimeException('Unable to lock the automation execution log.');
            }
            fwrite($handle, json_encode($record, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR).PHP_EOL);
            fflush($handle);
            flock($handle, LOCK_UN);
        } finally {
            fclose($handle);
        }
    }

    private function queueKey(Job $job): string
    {
        return (string) ($job->uuid() ?? $job->getJobId() ?? spl_object_id($job));
    }

    private function output(Event $task): string
    {
        $path = $task->output ?? null;

        return is_string($path) && is_file($path)
            ? trim((string) file_get_contents($path))
            : '';
    }

    private function processedCount(string $output): ?int
    {
        if (preg_match('/(?:processed|updated|validated|queued|generated)\s+(\d+)/i', $output, $matches) === 1) {
            return (int) $matches[1];
        }

        return null;
    }

    private function path(): string
    {
        return (string) config('awcc_lifecycle.execution_log_path', storage_path('logs/automation-executions.jsonl'));
    }
}
