<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class DynamicDescriptor extends Data
{
    public function __construct(
        public ?string $merchantName = null,
        public ?string $cityName = null,
        public ?string $countryCode = null,
    ) {
        //
    }

    public function asApiPayload(): array
    {
        return [
            'merchant_name' => $this->merchantName,
            'city_name' => $this->cityName,
            'country_code' => $this->countryCode,
        ];
    }
}
