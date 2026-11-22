<?php

namespace App\Services;

use App\Models\AutomationAuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AutomationAuditLogger
{
    /**
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     * @param  array<string, mixed>|null  $metadata
     */
    public function record(
        string $category,
        string $eventType,
        string $deduplicationKey,
        string $source,
        string $mode,
        ?Model $subject = null,
        ?User $actor = null,
        ?array $before = null,
        ?array $after = null,
        ?array $metadata = null,
    ): bool {
        $log = AutomationAuditLog::query()->firstOrCreate(
            ['deduplication_key' => $deduplicationKey],
            [
                'category' => $category,
                'event_type' => $eventType,
                'subject_type' => $subject?->getMorphClass(),
                'subject_id' => $subject?->getKey(),
                'actor_id' => $actor?->getKey(),
                'source' => $source,
                'mode' => $mode,
                'before_state' => $before,
                'after_state' => $after,
                'metadata' => $metadata,
                'occurred_at' => now(),
            ],
        );

        return $log->wasRecentlyCreated;
    }
}
