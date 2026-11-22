<?php

namespace App\Notifications;

use App\Models\ServiceSimcard;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PackageLifecycleAdminNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly ServiceSimcard $subscription,
        public readonly string $eventType,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'category' => 'package_lifecycle',
            'event_type' => $this->eventType,
            'subscription_id' => $this->subscription->id,
            'simcard_id' => $this->subscription->simcard_id,
            'service_id' => $this->subscription->service_id,
            'expires_at' => $this->subscription->expires_at?->toIso8601String(),
        ];
    }
}
