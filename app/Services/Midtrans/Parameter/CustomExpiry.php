<?php

namespace App\Services\Midtrans\Parameter;

use App\Services\Midtrans\Enums\DurationUnit;
use Spatie\LaravelData\Data;

class CustomExpiry extends Data
{
    public function __construct(
        public int $expiryDuration = 60,
        public ?string $unit = 'minute',
    ) {}

    public function asApiPayload(): array
    {
        return [
            'expiry_duration' => $this->expiryDuration,
            'unit' => DurationUnit::findOrDefault($this->unit)->getKey(),
        ];
    }
}
