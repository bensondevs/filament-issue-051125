<?php

namespace App\Services\Midtrans\Contracts;

interface TransactionDetails
{
    public function getMidtransOrderId(): string;

    public function getMidtransGrossAmount(): int;
}
