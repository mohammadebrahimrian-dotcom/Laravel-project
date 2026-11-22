<?php

namespace App\Notifications;

use App\Models\Billing;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OverdueBillingAdminNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Billing $billing,
        public readonly string $reminderDate,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, int|float|string>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'billing_id' => $this->billing->id,
            'customer_name' => $this->billing->customer_name,
            'amount' => (string) $this->billing->amount,
            'due_date' => $this->billing->due_date->toDateString(),
            'reminder_date' => $this->reminderDate,
        ];
    }
}
