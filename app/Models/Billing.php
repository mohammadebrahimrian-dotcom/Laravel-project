<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Billing extends Model
{
    use HasFactory;

    public const STATUS_PAID = 'Paid';

    public const STATUS_PENDING = 'Pending';

    public const STATUS_OVERDUE = 'Overdue';

    public const STATUSES = [
        self::STATUS_PAID,
        self::STATUS_PENDING,
        self::STATUS_OVERDUE,
    ];

    protected $fillable = [
        'customer_id',
        'customer_name',
        'amount',
        'status',
        'due_date',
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

    public function scopeEligibleForOverdue(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PENDING)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today()->toDateString());
    }

    public function scopeEligibleForOverdueReminder(Builder $query): Builder
    {
        return $query
            ->whereIn('status', [self::STATUS_PENDING, self::STATUS_OVERDUE])
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today()->toDateString());
    }

    public static function resolveStatus(string $requestedStatus, ?string $dueDate): string
    {
        if ($requestedStatus === self::STATUS_PAID) {
            return self::STATUS_PAID;
        }

        if ($dueDate !== null && Carbon::parse($dueDate)->toDateString() < today()->toDateString()) {
            return self::STATUS_OVERDUE;
        }

        return self::STATUS_PENDING;
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
