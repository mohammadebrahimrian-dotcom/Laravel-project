<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ServiceSimcard extends Pivot
{
    public const STATUS_ACTIVE = 'Active';

    public const STATUS_EXPIRED = 'Expired';

    public const STATUS_CANCELLED = 'Cancelled';

    public const STATUS_RENEWAL_PENDING = 'RenewalPending';

    public const STATUS_RENEWAL_FAILED = 'RenewalFailed';

    public $incrementing = true;

    protected $table = 'service_simcard';

    protected $fillable = [
        'simcard_id',
        'service_id',
        'activated_at',
        'expires_at',
        'auto_renew',
        'status',
        'last_renewed_at',
        'expiration_warning_sent_at',
        'renewal_failed_at',
        'renewal_failure_reason',
    ];

    protected function casts(): array
    {
        return [
            'activated_at' => 'datetime',
            'expires_at' => 'datetime',
            'auto_renew' => 'boolean',
            'last_renewed_at' => 'datetime',
            'expiration_warning_sent_at' => 'datetime',
            'renewal_failed_at' => 'datetime',
        ];
    }

    public function simcard(): BelongsTo
    {
        return $this->belongsTo(Simcard::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
