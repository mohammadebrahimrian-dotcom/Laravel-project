<?php

namespace App\Jobs;

use App\Models\Billing;
use App\Models\User;
use App\Notifications\OverdueBillingAdminNotification;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class NotifyAdminsOfOverdueBilling implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $billingId,
        public readonly string $reminderDate,
    ) {}

    public function uniqueId(): string
    {
        return $this->billingId.':'.$this->reminderDate;
    }

    public function handle(): void
    {
        $reminderDate = Carbon::parse($this->reminderDate)->toDateString();

        DB::transaction(function () use ($reminderDate): void {
            $bill = Billing::query()->lockForUpdate()->find($this->billingId);
            if ($bill === null
                || ! in_array($bill->status, [Billing::STATUS_PENDING, Billing::STATUS_OVERDUE], true)
                || $bill->due_date === null
                || ! $bill->due_date->lt(today())) {
                return;
            }

            $admins = User::query()
                ->where('role', 'Admin')
                ->where('status', 'Active')
                ->get();
            if ($admins->isEmpty()) {
                return;
            }

            $claimed = DB::table('billing_reminder_cycles')->insertOrIgnore([
                'billing_id' => $bill->id,
                'reminder_date' => $reminderDate,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            if ($claimed !== 1) {
                return;
            }

            foreach ($admins as $admin) {
                $admin->notify(new OverdueBillingAdminNotification($bill, $reminderDate));
            }
        });
    }
}
