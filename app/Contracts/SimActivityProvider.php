<?php

namespace App\Contracts;

use App\Data\VerifiedSimActivity;

interface SimActivityProvider
{
    public function source(): string;

    /**
     * @return iterable<VerifiedSimActivity>
     */
    public function activities(): iterable;
}
