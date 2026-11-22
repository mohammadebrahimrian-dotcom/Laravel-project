<?php

namespace App\Notifications;

use App\Models\ServiceSimcard;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PackageExpirationCustomerNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly ServiceSimcard $subscription) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'category' => 'package_expiration',
            'subscription_id' => $this->subscription->id,
            'simcard_id' => $this->subscription->simcard_id,
            'service_id' => $this->subscription->service_id,
            'service_name' => $this->subscription->service?->name,
            'expires_at' => $this->subscription->expires_at?->toIso8601String(),
            'message' => 'Your package expires in 3 calendar days.',
        ];
    }
}
