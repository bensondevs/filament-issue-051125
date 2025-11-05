<?php

namespace App\Services\Midtrans\Parameter;

use App\Services\Midtrans\Contracts\TransactionItem;
use Spatie\LaravelData\Data;

class ItemDetail extends Data
{
    public function __construct(
        public string $id,
        public int $price,
        public int $quantity,
        public string $name,
    ) {
        //
    }

    public static function make(TransactionItem $transactionItem): static
    {
        return new static(
            id: $transactionItem->getId(),
            price: $transactionItem->getPrice(),
            quantity: $transactionItem->getQuantity(),
            name: $transactionItem->getName(),
        );
    }

    public function asApiPayload(): array
    {
        return [
            'id' => $this->id,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'name' => $this->name,
        ];
    }
}
