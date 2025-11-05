<?php

namespace App\Services\Midtrans\Contracts;

interface TransactionItem
{
    public function getId(): string;

    public function getPrice(): int;

    public function getQuantity(): int;

    public function getName(): string;
}
