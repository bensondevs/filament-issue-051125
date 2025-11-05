<?php

namespace App\Models;

use App\Models\Concerns\HasHashId;
use App\Services\Midtrans\Contracts\TransactionDetails;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property string $midtrans_order_id
 * @property Collection<int, PurchaseProduct> $purchaseProducts
 * @property ?string $midtrans_redirect_url
 * @property ?string $midtrans_snap_token
 * @property ?CarbonInterface $reminder_at
 * @property ?LeadCapture $leadCapture
 * @property ?CarbonInterface $expired_at
 * @property ?CarbonInterface $payment_received_at
 * @property ?CarbonInterface $denied_at
 *
 * @method static Builder | static unpaid()
 * @method static Builder | static shouldRemindNow()
 */
class Purchase extends Model implements TransactionDetails
{
    use HasFactory;
    use HasHashId;
    use SoftDeletes;

    public function casts(): array
    {
        return [
            'payment_received_at' => 'datetime',
            'expired_at' => 'datetime',
            'reminder_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
        ];
    }

    public static function findByMidtransOrderId(string $midtransOrderId): ?self
    {
        return self::query()
            ->where('midtrans_order_id', $midtransOrderId)
            ->first();
    }

    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->whereNull([
            'payment_received_at',
            'denied_at',
            'expired_at',
        ]);
    }

    public function scopeShouldRemindNow(Builder $query): Builder
    {
        return $query->where('reminder_at', '<=', now());
    }

    public function leadCapture(): BelongsTo
    {
        return $this->belongsTo(LeadCapture::class);
    }

    public function purchaseProducts(): HasMany
    {
        return $this->hasMany(PurchaseProduct::class);
    }

    public function products(): HasManyThrough
    {
        return $this->hasManyThrough(
            Product::class,
            PurchaseProduct::class,
        );
    }

    public function generateMidtransOrderId(): string
    {
        return $this->midtrans_order_id = now()->timestamp . '-' . $this->getKey();
    }

    public function getMidtransOrderId(): string
    {
        if (filled($this->midtrans_order_id)) {
            return $this->midtrans_order_id;
        }

        return $this->generateMidtransOrderId();
    }

    public function getMidtransGrossAmount(): int
    {
        $lineTotals = fn (PurchaseProduct $purchaseProduct): int => $purchaseProduct->getLineTotal();

        return $this->purchaseProducts->sum($lineTotals);
    }

    public function addProduct(Product $product, int $quantity = 1): PurchaseProduct
    {
        $pivot = new PurchaseProduct;
        $pivot->purchase()->associate($this);
        $pivot->product()->associate($product);
        $pivot->name = $product->getName();
        $pivot->description = $product->getDescription();
        $pivot->quantity = $quantity;
        $pivot->save();

        $price = $product->getPrice(asModel: true)->replicate();
        $price->priceable()->associate($pivot);
        $price->save();

        return $pivot;
    }

    public function getReminderEmail(): ?string
    {
        return $this->leadCapture->email;
    }

    public function recordPaymentReceived(?CarbonInterface $receivedAt = null): bool
    {
        $this->payment_received_at = $receivedAt ?? now();

        return $this->save();
    }

    public function recordPaymentDenied(?CarbonInterface $deniedAt = null): bool
    {
        $this->denied_at = $deniedAt ?? now();

        return $this->save();
    }
}
