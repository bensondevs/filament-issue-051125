<?php

namespace App\Services\Midtrans\Request\Concerns;

use App\Services\Midtrans\Contracts\TransactionItem;
use App\Services\Midtrans\Parameter\ItemDetail;
use Illuminate\Support\Collection;

trait HasItemDetails
{
    public function getItemDetails(): ?array
    {
        return $this->itemDetails?->toArray();
    }

    public function setItemDetails(?array $itemDetails): static
    {
        $this->itemDetails = ItemDetail::collect($itemDetails);

        return $this;
    }

    public function addItemDetails(array | ItemDetail $itemDetail): static
    {
        $itemDetail = $itemDetail instanceof ItemDetail ? $itemDetail : ItemDetail::from($itemDetail);

        if (! $this->itemDetails instanceof Collection) {
            $this->itemDetails = collect();
        }

        $this->itemDetails = $this->itemDetails->push($itemDetail);

        return $this;
    }

    public function addItemDetailsFromTransactionItem(TransactionItem $item): static
    {
        return $this->addItemDetails(ItemDetail::make($item));
    }

    public function addItemDetailsAttributes(
        string $id,
        int $price,
        int $quantity,
        string $name,
    ): static {
        return $this->addItemDetails(ItemDetail::from([
            'id' => $id,
            'price' => $price,
            'quantity' => $quantity,
            'name' => $name,
        ]));
    }
}
