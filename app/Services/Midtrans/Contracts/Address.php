<?php

namespace App\Services\Midtrans\Contracts;

interface Address
{
    public function getAddress(): ?string;

    public function getCity(): ?string;

    public function getPostalCode(): ?string;

    public function getCountryCode(): ?string;
}
