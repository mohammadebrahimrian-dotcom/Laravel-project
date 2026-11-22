<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AutomationExecutionStore;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Contracts\Queue\Job;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AutomationExecutionHistoryTest extends TestCase
{
    use RefreshDatabase;

    private string $executionLog;

    protected function setUp(): void
    {
        parent::setUp();

        $this->executionLog = storage_path('framework/testing/automation-executions-'.uniqid().'.jsonl');
        config()->set('awcc_lifecycle.execution_log_path', $this->executionLog);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        if (is_file($this->executionLog)) {
            unlink($this->executionLog);
        }

        parent::tearDown();
    }

    public function test_scheduler_heartbeat_records_persistent_automatic_execution_history(): void
    {
        Carbon::setTestNow('2026-11-21 12:34:00');

        $this->artisan('schedule:run')->assertExitCode(0);

        $history = app(AutomationExecutionStore::class)->recent();
        $this->assertCount(1, $history);
        $this->assertStringContainsString('awcc:automation-heartbeat', $history[0]['task']);
        $this->assertSame('success', $history[0]['status']);
        $this->assertSame(0, $history[0]['processed_count']);
        $this->assertSame('laravel_scheduler', $history[0]['source']);
        $this->assertSame('2026-11-21T12:34:00+04:30', $history[0]['started_at']);
    }

    public function test_admin_page_displays_scheduler_history(): void
    {
        Carbon::setTestNow('2026-11-21 12:34:00');
        $this->artisan('schedule:run')->assertExitCode(0);

        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
        $this->actingAs($admin)
            ->get(route('manage.automation.index'))
            ->assertOk()
            ->assertSee('Automatic scheduler executions')
            ->assertSee('awcc:automation-heartbeat');

        $this->assertCount(1, app(AutomationExecutionStore::class)->recent());
    }

    public function test_failed_scheduler_execution_records_failure_and_processed_count(): void
    {
        $outputPath = storage_path('framework/testing/failed-schedule-output-'.uniqid().'.log');
        file_put_contents($outputPath, 'Processed 3 records before failure.');

        $task = \Mockery::mock(Event::class);
        $task->exitCode = 1;
        $task->output = $outputPath;
        $task->shouldReceive('getSummaryForDisplay')->once()->andReturn('awcc:test-failure');
        $task->shouldReceive('getExpression')->once()->andReturn('* * * * *');

        $store = app(AutomationExecutionStore::class);
        $store->starting($task);
        $store->finished($task, 1.25);

        $history = $store->recent();
        $this->assertSame('failure', $history[0]['status']);
        $this->assertSame(3, $history[0]['processed_count']);
        $this->assertSame('Exit code 1', $history[0]['error']);

        unlink($outputPath);
    }

    public function test_queue_worker_execution_is_recorded_separately(): void
    {
        $job = \Mockery::mock(Job::class);
        $job->shouldReceive('uuid')->twice()->andReturn('queue-job-1001');
        $job->shouldReceive('resolveName')->once()->andReturn('App\\Jobs\\ProcessPackageExpirationWarning');
        $job->shouldReceive('getQueue')->once()->andReturn('default');
        $job->shouldReceive('getJobId')->once()->andReturn('42');
        $job->shouldReceive('attempts')->once()->andReturn(1);

        $store = app(AutomationExecutionStore::class);
        $store->queueStarting($job);
        $store->queueFinished($job, 'database', 250.0);

        $history = $store->recent();
        $this->assertSame('queue_worker', $history[0]['source']);
        $this->assertSame('success', $history[0]['status']);
        $this->assertSame(1, $history[0]['processed_count']);
        $this->assertSame('queue:App\\Jobs\\ProcessPackageExpirationWarning', $history[0]['task']);
    }
}
