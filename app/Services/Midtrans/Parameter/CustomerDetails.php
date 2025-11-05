<?php

namespace App\Services\Midtrans\Parameter;

use App\Services\Midtrans\Contracts\Customer as CustomerContract;
use Spatie\LaravelData\Data;

class CustomerDetails extends Data
{
    public function __construct(
        public string $email,
        public string $firstName,
        public string $phone,
        public ?string $lastName = null,
        public ?array $billingAddress = null,
        public ?array $shippingAddress = null,
    ) {}

    public static function make(CustomerContract $customer): static
    {
        return self::from($customer->asMidtransCustomer());
    }

    public function asApiPayload(): array
    {
        return array_filter([
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'billing_address' => $this->billingAddress,
            'shipping_address' => $this->shippingAddress,
        ]);
    }
}
