<?php

namespace App\Events\Midtrans\Concerns;

trait HasMidtransPayload
{
    protected function getTransactionStatus(): string
    {
        return $this->payload['transaction_status'] ?? 'deny';
    }

    protected function getFraudStatus(): string
    {
        return $this->payload['fraud_status'] ?? 'deny';
    }

    protected function getPaymentType(): string
    {
        return $this->payload['payment_type'] ?? 'bank_transfer';
    }
}
