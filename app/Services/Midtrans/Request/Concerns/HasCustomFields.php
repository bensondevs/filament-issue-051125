<?php

namespace App\Services\Midtrans\Request\Concerns;

trait HasCustomFields
{
    public function setCustomFields(array $customFields): static
    {
        ksort($customFields);
        $customFields = array_values($customFields);

        $this->customField1 = $customFields[0] ?? null;
        $this->customField2 = $customFields[1] ?? null;
        $this->customField3 = $customFields[2] ?? null;

        return $this;
    }

    public function getCustomField1(): ?string
    {
        return $this->customField1;
    }

    public function setCustomField1(?string $customField1): static
    {
        $this->customField1 = $customField1;

        return $this;
    }

    public function getCustomField2(): ?string
    {
        return $this->customField2;
    }

    public function setCustomField2(?string $customField2): static
    {
        $this->customField2 = $customField2;

        return $this;
    }

    public function getCustomField3(): ?string
    {
        return $this->customField3;
    }

    public function setCustomField3(?string $customField3): static
    {
        $this->customField3 = $customField3;

        return $this;
    }
}
