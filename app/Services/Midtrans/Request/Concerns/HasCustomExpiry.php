<?php

namespace App\Services\Midtrans\Request\Concerns;

use App\Services\Midtrans\Enums\DurationUnit;
use App\Services\Midtrans\Parameter\CustomExpiry;

trait HasCustomExpiry
{
    public function getCustomExpiry(): ?array
    {
        return $this->customExpiry?->asApiPayload();
    }

    public function setCustomExpiry(array | CustomExpiry $customExpiry): static
    {
        $this->customExpiry = match (true) {
            is_array($customExpiry) => CustomExpiry::from($customExpiry),
            $customExpiry instanceof CustomExpiry => $customExpiry,
        };

        return $this;
    }

    public function setCustomExpiryAttributes(
        int $expiryDuration,
        DurationUnit | string $unit = 'minute',
    ): static {
        $unit = $unit instanceof DurationUnit ? $unit : DurationUnit::findOrDefault($unit);

        return $this->setCustomExpiry([
            'expiry_duration' => $expiryDuration,
            'unit' => $unit->getKey(),
        ]);
    }
}
