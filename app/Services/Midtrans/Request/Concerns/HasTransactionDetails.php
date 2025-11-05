<?php

namespace App\Services\Midtrans\Request\Concerns;

use App\Services\Midtrans\Parameter\TransactionDetails;

trait HasTransactionDetails
{
    public function getTransactionDetails(): array
    {
        if (blank($this->transactionDetails)) {
            return [];
        }

        return $this->transactionDetails->asApiPayload();
    }

    public function setTransactionDetails(array | TransactionDetails $transactionDetails): static
    {
        $this->transactionDetails = $transactionDetails instanceof TransactionDetails
            ? $transactionDetails
            : TransactionDetails::from($transactionDetails);

        return $this;
    }

    public function setTransactionDetailsAttributes(string $orderId, int $grossAmount): static
    {
        $this->transactionDetails = TransactionDetails::from([
            'orderId' => $orderId,
            'grossAmount' => $grossAmount,
        ]);

        return $this;
    }
}
