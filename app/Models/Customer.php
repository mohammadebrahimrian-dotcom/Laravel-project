<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'phone', 'email'];

    public function maskedPhone(): string
    {
        $length = mb_strlen($this->phone);
        if ($length <= 6) {
            return str_repeat('•', $length);
        }

        return mb_substr($this->phone, 0, 4)
            .str_repeat('•', $length - 6)
            .mb_substr($this->phone, -2);
    }

    public function maskedName(): string
    {
        return collect(preg_split('/\s+/u', trim($this->name)) ?: [])
            ->filter()
            ->map(function (string $part): string {
                $length = mb_strlen($part);

                return $length <= 1
                    ? '•'
                    : mb_substr($part, 0, 1).str_repeat('•', $length - 1);
            })
            ->implode(' ');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function simcards(): HasMany
    {
        return $this->hasMany(Simcard::class);
    }

    public function billings(): HasMany
    {
        return $this->hasMany(Billing::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class)->withTimestamps();
    }
}
