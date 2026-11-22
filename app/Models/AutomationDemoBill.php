<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomationDemoBill extends Model
{
    protected $fillable = [
        'customer_name',
        'amount',
        'due_date',
        'status',
        'notified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'due_date' => 'date',
            'notified_at' => 'datetime',
        ];
    }

    public function applyExistingOverdueRule(): bool
    {
        $resolvedStatus = Billing::resolveStatus(
            $this->status,
            $this->due_date?->toDateString(),
        );

        if ($resolvedStatus === $this->status) {
            return false;
        }

        return $this->forceFill(['status' => $resolvedStatus])->save();
    }

    public function simulateLocalNotification(): bool
    {
        if ($this->notified_at !== null) {
            return false;
        }

        return $this->forceFill(['notified_at' => now()])->save();
    }
}
