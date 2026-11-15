<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'icon', 'points'];

    protected function casts(): array
    {
        return ['points' => 'array'];
    }
}
