<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class Expiry extends Data
{
    public function __construct(
        public ?string $startTime = null,
        public ?string $unit = null,
        public ?int $duration = null,
    ) {}

    public function asApiPayload(): array
    {
        return [
            'start_time' => $this->startTime,
            'unit' => $this->unit,
            'duration' => $this->duration,
        ];
    }
}
