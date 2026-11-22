<?php

namespace App\Jobs;

use App\Models\ServiceSimcard;
use App\Services\PackageLifecycleService;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessPackageExpirationWarning implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $uniqueFor = 3600;

    public function __construct(
        public readonly int $subscriptionId,
        public readonly string $expirationCycle,
    ) {}

    public function uniqueId(): string
    {
        return $this->subscriptionId.':'.$this->expirationCycle;
    }

    public function handle(PackageLifecycleService $service): void
    {
        $subscription = ServiceSimcard::query()->find($this->subscriptionId);
        if ($subscription !== null) {
            $service->processExpirationWarning($subscription);
            $service->deliverExpirationWarning($subscription->fresh());
        }
    }
}
