<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class Shopeepay extends Data
{
    public function __construct(
        public ?string $callbackUrl = null,
    ) {}

    public function asApiPayload(): array
    {
        return [
            'callback_url' => $this->callbackUrl,
        ];
    }
}
