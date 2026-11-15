<?php

namespace App\Notifications;

use App\Models\Billing;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BillingDueNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly Billing $billing) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('AWCC payment reminder')
            ->greeting("Hello {$this->billing->customer_name},")
            ->line("Your bill of {$this->billing->amount} AFN is due.")
            ->line('Due date: '.$this->billing->due_date?->toDateString())
            ->line('Please contact AWCC to arrange payment.');
    }
}
