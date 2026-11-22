<?php

namespace App\Notifications;

use App\Models\Simcard;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SimLifecycleAdminNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Simcard $simcard,
        public readonly string $eventType,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'category' => 'sim_lifecycle',
            'event_type' => $this->eventType,
            'simcard_id' => $this->simcard->id,
            'sim_number' => $this->simcard->number,
            'last_activity_at' => $this->simcard->last_activity_at?->toIso8601String(),
        ];
    }
}
