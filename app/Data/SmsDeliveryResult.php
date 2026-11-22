<?php

namespace App\Data;

final readonly class SmsDeliveryResult
{
    public const PENDING = 'Pending';

    public const SENT = 'Sent';

    public const FAILED = 'Failed';

    public const DELIVERED = 'Delivered';

    public function __construct(
        public string $status,
        public ?string $providerMessageId = null,
        public ?string $providerStatus = null,
        public ?string $failureReason = null,
    ) {}
}
