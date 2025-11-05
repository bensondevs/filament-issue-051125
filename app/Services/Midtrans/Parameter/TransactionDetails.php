<?php

namespace App\Services\Midtrans\Parameter;

use App\Services\Midtrans\Contracts\TransactionDetails as ModelContract;
use Spatie\LaravelData\Data;

class TransactionDetails extends Data
{
    public function __construct(
        public string $orderId,
        public int $grossAmount,
    ) {
        //
    }

    public static function make(ModelContract $transaction): static
    {
        return new static(
            orderId: $transaction->getMidtransOrderId(),
            grossAmount: $transaction->getMidtransGrossAmount(),
        );
    }

    public function asApiPayload(): array
    {
        return [
            'order_id' => $this->orderId,
            'gross_amount' => $this->grossAmount,
        ];
    }
}
