<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class Recurring extends Data
{
    public function __construct(
        public ?bool $required = null,
        public ?string $startTime = null,
        public ?string $intervalUnit = null,
    ) {}

    public function asApiPayload(): array
    {
        return [
            'required' => $this->required,
            'start_time' => $this->startTime,
            'interval_unit' => $this->intervalUnit,
        ];
    }
}
