<?php

namespace App\Providers;

use App\Contracts\SimActivityProvider;
use App\Contracts\SmsProvider;
use App\Services\AutomationExecutionStore;
use App\Services\SimActivity\NullSimActivityProvider;
use App\Services\Sms\DisabledSmsProvider;
use Illuminate\Console\Events\ScheduledTaskFailed;
use Illuminate\Console\Events\ScheduledTaskFinished;
use Illuminate\Console\Events\ScheduledTaskStarting;
use Illuminate\Queue\Events\JobExceptionOccurred;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->useLangPath(resource_path('lang'));
        $this->app->bind(SimActivityProvider::class, NullSimActivityProvider::class);
        $this->app->bind(SmsProvider::class, DisabledSmsProvider::class);
        $this->app->singleton(AutomationExecutionStore::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(ScheduledTaskStarting::class, function (ScheduledTaskStarting $event): void {
            $this->recordExecutionEvent(fn () => app(AutomationExecutionStore::class)->starting($event->task));
        });
        Event::listen(ScheduledTaskFinished::class, function (ScheduledTaskFinished $event): void {
            $this->recordExecutionEvent(fn () => app(AutomationExecutionStore::class)->finished($event->task, $event->runtime));
        });
        Event::listen(ScheduledTaskFailed::class, function (ScheduledTaskFailed $event): void {
            $this->recordExecutionEvent(fn () => app(AutomationExecutionStore::class)->failed($event->task, $event->exception));
        });
        Event::listen(JobProcessing::class, function (JobProcessing $event): void {
            $this->recordExecutionEvent(fn () => app(AutomationExecutionStore::class)->queueStarting($event->job));
        });
        Event::listen(JobProcessed::class, function (JobProcessed $event): void {
            $this->recordExecutionEvent(fn () => app(AutomationExecutionStore::class)->queueFinished($event->job, $event->connectionName, $event->duration));
        });
        Event::listen(JobExceptionOccurred::class, function (JobExceptionOccurred $event): void {
            $this->recordExecutionEvent(fn () => app(AutomationExecutionStore::class)->queueFailed($event->job, $event->connectionName, $event->exception));
        });
    }

    private function recordExecutionEvent(callable $callback): void
    {
        try {
            $callback();
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
