<?php

namespace App\Jobs;

use App\Models\Billing;
use App\Notifications\BillingDueNotification;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;
use RuntimeException;

class SendBillingDueNotification implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public readonly int $billingId) {}

    public function uniqueId(): string
    {
        return (string) $this->billingId;
    }

    public function handle(): void
    {
        if (! config('services.awcc.billing_email_reminders')) {
            return;
        }

        $bill = Billing::with('customer')->findOrFail($this->billingId);
        if (! in_array($bill->status, [Billing::STATUS_PENDING, Billing::STATUS_OVERDUE], true)
            || $bill->notified_at !== null) {
            return;
        }

        $email = $bill->customer?->email;
        if (! $email) {
            throw new RuntimeException("Billing record {$bill->id} has no customer email for notification.");
        }

        Notification::route('mail', $email)->notify(new BillingDueNotification($bill));

        $bill->update(['notified_at' => now()]);
    }
}
