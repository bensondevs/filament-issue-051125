<?php

namespace App\Services\Midtrans\Request\Concerns;

use App\Services\Midtrans\Contracts\Customer;
use App\Services\Midtrans\Parameter\CustomerDetails;

trait HasCustomerDetails
{
    public function getCustomerDetails(): ?array
    {
        return $this->customerDetails?->asApiPayload();
    }

    public function setCustomerDetails(array | Customer | CustomerDetails $customerDetails): static
    {
        $this->customerDetails = match (true) {
            is_array($customerDetails) => CustomerDetails::from($customerDetails),
            $customerDetails instanceof Customer => CustomerDetails::make($customerDetails),
            $customerDetails instanceof CustomerDetails => $customerDetails,
        };

        return $this;
    }

    public function setCustomer(Customer $customer): static
    {
        return $this->setCustomerDetails($customer);
    }

    public function setCustomerDetailsAttributes(
        string $email,
        string $firstName,
        string $phone,
        ?string $lastName = null,
        ?array $billingAddress = null,
        ?array $shippingAddress = null,
    ): static {
        return $this->setCustomerDetails([
            'email' => $email,
            'firstName' => $firstName,
            'phone' => $phone,
            'lastName' => $lastName,
            'billingAddress' => $billingAddress,
            'shippingAddress' => $shippingAddress,
        ]);
    }
}
