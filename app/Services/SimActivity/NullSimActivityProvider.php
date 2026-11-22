<?php

namespace App\Services\SimActivity;

use App\Contracts\SimActivityProvider;

class NullSimActivityProvider implements SimActivityProvider
{
    public function source(): string
    {
        return 'none';
    }

    public function activities(): iterable
    {
        return [];
    }
}
