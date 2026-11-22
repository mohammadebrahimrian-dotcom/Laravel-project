<?php

namespace App\Services\Sms;

use App\Contracts\SmsProvider;
use App\Data\SmsDeliveryResult;

class DisabledSmsProvider implements SmsProvider
{
    public function send(string $recipient, string $message, string $idempotencyKey): SmsDeliveryResult
    {
        return new SmsDeliveryResult(
            status: SmsDeliveryResult::FAILED,
            failureReason: 'External SMS delivery is disabled and no approved provider is configured.',
        );
    }

    public function deliveryReceipt(string $providerMessageId): SmsDeliveryResult
    {
        return new SmsDeliveryResult(
            status: SmsDeliveryResult::FAILED,
            providerMessageId: $providerMessageId,
            failureReason: 'Delivery receipts are unavailable because SMS delivery is disabled.',
        );
    }
}
