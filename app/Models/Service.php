<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'price', 'status'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function customers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class)->withTimestamps();
    }

    public function simcards(): BelongsToMany
    {
        return $this->belongsToMany(Simcard::class)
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
}
