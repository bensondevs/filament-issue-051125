<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class Address extends Data
{
    public function __construct(
        public string $first_name,
        public string $last_name,
        public string $phone,
        public string $address,
        public string $city,
        public string $postal_code,
        public string $country_code,
    ) {}
}
