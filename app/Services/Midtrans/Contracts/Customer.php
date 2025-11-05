<?php

namespace App\Services\Midtrans\Contracts;

interface Customer
{
    public function asMidtransCustomer(): array;
}
