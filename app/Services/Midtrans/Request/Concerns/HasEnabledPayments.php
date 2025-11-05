<?php

namespace App\Services\Midtrans\Request\Concerns;

trait HasEnabledPayments
{
    public function addEnabledPayment(string $payment): static
    {
        if (! is_array($this->enabledPayments)) {
            $this->enabledPayments = [];
        }

        $this->enabledPayments[] = $payment;

        return $this;
    }

    public function setEnabledPayments(array $enabledPayments): static
    {
        $this->enabledPayments = $enabledPayments;

        return $this;
    }

    public function getEnabledPayments(): array
    {
        return $this->enabledPayments ?? [];
    }
}
