<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class Gopay extends Data
{
    public function __construct(
        public ?bool $enableCallback = null,
        public ?string $callbackUrl = null,
        public ?bool $tokenization = null,
        public ?string $phoneNumber = null,
        public ?string $countryCode = null,
    ) {}

    public function asApiPayload(): array
    {
        return [
            'enable_callback' => $this->enableCallback,
            'callback_url' => $this->callbackUrl,
            'tokenization' => $this->tokenization,
            'phone_number' => $this->phoneNumber,
            'country_code' => $this->countryCode,
        ];
    }
}
