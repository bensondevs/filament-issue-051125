<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class CreditCard extends Data
{
    public function __construct(
        public ?bool $saveCard = null,
        public ?bool $secure = null,
        public ?string $channel = null,
        public ?string $bank = null,
        public ?Installment $installment = null,
        public ?array $whitelistBins = null,
        public ?DynamicDescriptor $dynamicDescriptor = null,
    ) {
        //
    }

    public function asApiPayload(): array
    {
        return array_filter([
            'save_card' => $this->saveCard,
            'secure' => $this->secure,
            'channel' => $this->channel,
            'bank' => $this->bank,
            'installment' => $this->installment?->asApiPayload(),
            'whitelist_bins' => $this->whitelistBins,
            'dynamic_descriptor' => $this->dynamicDescriptor?->asApiPayload(),
        ]);
    }
}
