<?php

use App\Jobs\GenerateDailyBillingReport;
use App\Jobs\SendBillingDueNotification;
use App\Models\Billing;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schedule;
use Symfony\Component\Console\Command\Command;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('awcc:make-admin {email}', function (string $email): int {
    $user = User::where('email', $email)->first();
    if ($user === null) {
        $this->error('No registered user exists with that email address.');

        return Command::FAILURE;
    }

    $password = $this->secret('Set the administrator password');
    $confirmation = $this->secret('Confirm the administrator password');
    if (blank($password) || blank($confirmation) || ! hash_equals((string) $password, (string) $confirmation) || strlen((string) $password) < 8) {
        $this->error('Passwords must match and contain at least 8 characters.');

        return Command::FAILURE;
    }

    $user->forceFill([
        'role' => 'Admin',
        'status' => 'Active',
        'password' => Hash::make($password),
    ])->save();
    $this->info("{$user->email} is now an active administrator.");

    return Command::SUCCESS;
})->purpose('Promote a registered AWCC user to administrator');

Schedule::call(function (): void {
    Billing::query()
        ->with('customer')
        ->where('status', 'Pending')
        ->whereNotNull('due_date')
        ->whereDate('due_date', '<=', now()->toDateString())
        ->whereNull('notified_at')
        ->whereHas('customer')
        ->get()
        ->each(fn (Billing $bill) => SendBillingDueNotification::dispatch($bill->id));
})->name('awcc:notify-due-bills')->dailyAt('08:00')->withoutOverlapping();

Schedule::job(new GenerateDailyBillingReport)
    ->name('awcc:daily-billing-report')
    ->dailyAt('23:55')
    ->withoutOverlapping();
