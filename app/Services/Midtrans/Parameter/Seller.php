<?php

namespace App\Services\Midtrans\Parameter;

use App\Services\Midtrans\Contracts\Address;
use Spatie\LaravelData\Data;

class Seller extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public string $url,
        public Address $address,
    ) {}
}
