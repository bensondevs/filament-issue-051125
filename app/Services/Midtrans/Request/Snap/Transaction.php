<?php

namespace App\Services\Midtrans\Request\Snap;

use App\Services\Midtrans\Core\Authentication;
use App\Services\Midtrans\Core\Endpoint;
use App\Services\Midtrans\Parameter\BcaVa;
use App\Services\Midtrans\Parameter\BniVa;
use App\Services\Midtrans\Parameter\BriVa;
use App\Services\Midtrans\Parameter\Callbacks;
use App\Services\Midtrans\Parameter\CimbVa;
use App\Services\Midtrans\Parameter\CreditCard;
use App\Services\Midtrans\Parameter\CustomerDetails;
use App\Services\Midtrans\Parameter\Expiry;
use App\Services\Midtrans\Parameter\Gopay;
use App\Services\Midtrans\Parameter\PageExpiry;
use App\Services\Midtrans\Parameter\PermataVa;
use App\Services\Midtrans\Parameter\Recurring;
use App\Services\Midtrans\Parameter\Shopeepay;
use App\Services\Midtrans\Parameter\TransactionDetails;
use App\Services\Midtrans\Request\Concerns\HasBcaVa;
use App\Services\Midtrans\Request\Concerns\HasCreditCard;
use App\Services\Midtrans\Request\Concerns\HasCustomerDetails;
use App\Services\Midtrans\Request\Concerns\HasCustomExpiry;
use App\Services\Midtrans\Request\Concerns\HasCustomFields;
use App\Services\Midtrans\Request\Concerns\HasEnabledPayments;
use App\Services\Midtrans\Request\Concerns\HasItemDetails;
use App\Services\Midtrans\Request\Concerns\HasTransactionDetails;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class Transaction
{
    use HasBcaVa;
    use HasCreditCard;
    use HasCustomerDetails;
    use HasCustomExpiry;
    use HasCustomFields;
    use HasEnabledPayments;
    use HasItemDetails;
    use HasTransactionDetails;

    protected array $response = [];

    public function __construct(
        protected TransactionDetails | array | null $transactionDetails = null,
        protected ?Collection $itemDetails = null,
        protected ?CustomerDetails $customerDetails = null,
        protected ?array $enabledPayments = null,
        protected ?CreditCard $creditCard = null,
        protected ?BcaVa $bcaVa = null,
        protected ?PermataVa $permataVa = null,
        protected ?BniVa $bniVa = null,
        protected ?CimbVa $cimbVa = null,
        protected ?BriVa $briVa = null,
        protected ?Gopay $gopay = null,
        protected ?Shopeepay $shopeepay = null,
        protected ?Callbacks $callbacks = null,
        protected ?Expiry $expiry = null,
        protected ?PageExpiry $pageExpiry = null,
        protected ?string $customField1 = null,
        protected ?string $customField2 = null,
        protected ?string $customField3 = null,
        protected ?Recurring $recurring = null,
    ) {
        //
    }

    public static function make(
        TransactionDetails | array | null $transactionDetails = null,
    ): static {
        return new static(
            transactionDetails: $transactionDetails
                ? TransactionDetails::from($transactionDetails)
                : null,
        );
    }

    protected function getPayloadData(): array
    {
        return array_filter([
            'transaction_details' => $this->transactionDetails->asApiPayload(),
            'item_details' => $this->itemDetails->toArray(),
            'enabled_payments' => $this->enabledPayments,
            'credit_card' => $this->creditCard?->asApiPayload(),
            'bca_va' => $this->bcaVa?->asApiPayload(),
            'permata_va' => $this->permataVa?->asApiPayload(),
            'bni_va' => $this->bniVa?->asApiPayload(),
            'cimb_va' => $this->cimbVa?->asApiPayload(),
            'bri_va' => $this->briVa?->asApiPayload(),
            'gopay' => $this->gopay?->asApiPayload(),
            'shopeepay' => $this->shopeepay?->asApiPayload(),
            'callbacks' => $this->callbacks?->asApiPayload(),
            'expiry' => $this->expiry?->asApiPayload(),
            'page_expiry' => $this->pageExpiry?->asApiPayload(),
            'custom_field1' => $this->getCustomField1(),
            'custom_field2' => $this->getCustomField2(),
            'custom_field3' => $this->getCustomField3(),
            'recurring' => $this->recurring?->asApiPayload(),
        ], fn (mixed $value) => ! is_null($value));
    }

    public function send(): static
    {
        $this->response = Http::withHeaders(Authentication::apiHeaders())
            ->post(Endpoint::snapTransactionUrl(), $this->getPayloadData())
            ->json();

        return $this;
    }

    public function getResponse(): array
    {
        return $this->response ?? [];
    }

    public function getSnapToken(): ?string
    {
        return $this->getResponse()['token'] ?? null;
    }

    public function getRedirectUrl(): ?string
    {
        return $this->getResponse()['redirect_url'] ?? null;
    }
}
