<?php

namespace App\Services\Midtrans\Request\Concerns;

use App\Services\Midtrans\Parameter\CreditCard;
use App\Services\Midtrans\Parameter\DynamicDescriptor;
use App\Services\Midtrans\Parameter\Installment;

trait HasCreditCard
{
    public function getCreditCard(): ?CreditCard
    {
        return $this->creditCard;
    }

    public function setCreditCard(CreditCard $creditCard): static
    {
        $this->creditCard = $creditCard;

        return $this;
    }

    public function setCreditCardAttributes(
        ?bool $saveCard = null,
        ?bool $secure = null,
        ?string $channel = null,
        ?string $bank = null,
        ?Installment $installment = null,
        ?array $whitelistBins = null,
        ?DynamicDescriptor $dynamicDescriptor = null,
    ): static {
        return $this->setCreditCard(new CreditCard(
            saveCard: $saveCard,
            secure: $secure,
            channel: $channel,
            bank: $bank,
            installment: $installment,
            whitelistBins: $whitelistBins,
            dynamicDescriptor: $dynamicDescriptor,
        ));
    }
}
