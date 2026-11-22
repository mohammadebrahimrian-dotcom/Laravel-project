<?php

namespace App\Data;

use Illuminate\Support\Carbon;

final readonly class VerifiedSimActivity
{
    public function __construct(
        public int $simcardId,
        public Carbon $occurredAt,
        public string $source,
        public string $reference,
    ) {}
}
