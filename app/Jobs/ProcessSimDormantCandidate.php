<?php

namespace App\Jobs;

use App\Models\Simcard;
use App\Services\SimLifecycleService;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessSimDormantCandidate implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $uniqueFor = 3600;

    public function __construct(
        public readonly int $simcardId,
        public readonly string $activityCycle,
    ) {}

    public function uniqueId(): string
    {
        return $this->simcardId.':'.$this->activityCycle;
    }

    public function handle(SimLifecycleService $service): void
    {
        $simcard = Simcard::query()->find($this->simcardId);
        if ($simcard !== null) {
            $service->processDormantCandidate($simcard);
        }
    }
}
