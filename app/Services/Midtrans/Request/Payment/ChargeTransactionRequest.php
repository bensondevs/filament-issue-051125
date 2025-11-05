<?php

namespace App\Services\Midtrans\Request\Payment;

use App\Services\Midtrans\Core\Authentication;
use App\Services\Midtrans\Core\Endpoint;
use App\Services\Midtrans\Enums\PaymentType;
use App\Services\Midtrans\Parameter\CustomerDetails;
use App\Services\Midtrans\Parameter\CustomExpiry;
use App\Services\Midtrans\Parameter\TransactionDetails;
use App\Services\Midtrans\Request\Concerns\HasCustomerDetails;
use App\Services\Midtrans\Request\Concerns\HasCustomExpiry;
use App\Services\Midtrans\Request\Concerns\HasCustomFields;
use App\Services\Midtrans\Request\Concerns\HasItemDetails;
use App\Services\Midtrans\Request\Concerns\HasTransactionDetails;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class ChargeTransactionRequest
{
    use HasCustomerDetails;
    use HasCustomExpiry;
    use HasCustomFields;
    use HasItemDetails;
    use HasTransactionDetails;

    public function __construct(
        protected ?PaymentType $paymentType = null,
        protected ?TransactionDetails $transactionDetails = null,
        protected ?Collection $itemDetails = null,
        protected ?CustomerDetails $customerDetails = null,
        protected ?string $customField1 = null,
        protected ?string $customField2 = null,
        protected ?string $customField3 = null,
        protected ?CustomExpiry $customExpiry = null,
        protected ?array $metadata = [],
        protected array $extra = [],
    ) {}

    public static function make(
        PaymentType | string | null $paymentType = null,
        TransactionDetails | array | null $transactionDetails = null,
    ): static {
        return new static(
            paymentType: $paymentType ? PaymentType::findOrDefault($paymentType) : null,
            transactionDetails: $transactionDetails ? TransactionDetails::from($transactionDetails) : null,
        );
    }

    public function getPayloadData(): array
    {
        $basePayload = [
            'payment_type' => $this->getPaymentType(),
            'transaction_details' => $this->getTransactionDetails(),
            'item_details' => $this->getItemDetails(),
            'customer_details' => $this->getCustomerDetails(),
            'custom_field1' => $this->getCustomField1(),
            'custom_field2' => $this->getCustomField2(),
            'custom_field3' => $this->getCustomField3(),
            'custom_expiry' => $this->getCustomExpiry(),
            'metadata' => $this->getMetadata(),
        ];

        $extraPayload = collect($this->extra)
            ->filter(fn (mixed $value): bool => filled($value))
            ->mapWithKeys(fn (mixed $value, string | int $key): array => [
                str((string) $key)->snake()->toString() => $value,
            ])
            ->all();

        return array_filter(
            array_merge($basePayload, $extraPayload),
            fn (mixed $value): bool => filled($value),
        );
    }

    public function send(): ?array
    {
        $response = Http::withHeaders(Authentication::apiHeaders())->post(
            Endpoint::transactionUrl(),
            $this->getPayloadData(),
        );

        if ($response->failed()) {
            return null;
        }

        return $response->json();
    }

    public function getPaymentType(): string
    {
        return PaymentType::findOrDefault($this->paymentType)->getKey();
    }

    public function setPaymentType(PaymentType | string $paymentType): static
    {
        $this->paymentType = $paymentType;

        return $this;
    }

    public function getMetadata(): ?array
    {
        return $this->metadata;
    }

    public function setMetadata(?array $metadata): static
    {
        $this->metadata = $metadata;

        return $this;
    }

    public function getExtra(): array
    {
        return $this->extra;
    }

    public function setExtra(array $extra): static
    {
        $this->extra = $extra;

        return $this;
    }
}
