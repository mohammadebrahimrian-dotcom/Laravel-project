<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Simcard extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'Active';

    public const STATUS_INACTIVE = 'Inactive';

    protected $fillable = [
        'customer_id',
        'number',
        'type',
        'status',
        'last_activity_at',
        'last_activity_source',
        'last_activity_verified_at',
        'inactivity_warning_sent_at',
        'dormant_candidate_at',
        'inactivation_approved_at',
        'inactivation_approved_by',
        'inactivated_at',
        'inactivation_reason',
        'automatic_inactivation_exempt',
    ];

    protected function casts(): array
    {
        return [
            'last_activity_at' => 'datetime',
            'last_activity_verified_at' => 'datetime',
            'inactivity_warning_sent_at' => 'datetime',
            'dormant_candidate_at' => 'datetime',
            'inactivation_approved_at' => 'datetime',
            'inactivated_at' => 'datetime',
            'automatic_inactivation_exempt' => 'boolean',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function inactivationApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inactivation_approved_by');
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class)
            ->using(ServiceSimcard::class)
            ->withPivot([
                'id',
                'activated_at',
                'expires_at',
                'auto_renew',
                'status',
                'last_renewed_at',
                'expiration_warning_sent_at',
                'renewal_failed_at',
                'renewal_failure_reason',
            ])
            ->withTimestamps();
    }

    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AutomationAuditLog::class, 'subject');
    }
}
