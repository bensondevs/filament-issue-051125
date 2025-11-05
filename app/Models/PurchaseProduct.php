<?php

namespace App\Models;

use App\Services\Midtrans\Contracts\TransactionItem;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Whitecube\LaravelPrices\HasPrices;

/**
 * @property int $quantity
 * @property string $name
 */
class PurchaseProduct extends Pivot implements TransactionItem
{
    public $incrementing = true;

    use HasPrices {
        getPrice as getPriceModel;
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function setProduct(Product $product): static
    {
        $this->product()->associate($product);
        $this->name = $product->getName();
        $this->description = $product->getDescription();
        $this->price = $product->getPrice();

        return $this;
    }

    public function getLineTotal(): int
    {
        return $this->quantity * $this->getPrice();
    }

    public function getId(): string
    {
        return strval($this->getKey());
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): int
    {
        return $this->getPriceModel()
            ->base()
            ->getAmount()
            ->toInt();
    }
}
