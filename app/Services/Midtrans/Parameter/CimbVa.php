<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class CimbVa extends Data
{
    public function __construct(
        public ?string $vaNumber = null,
    ) {}

    public function asApiPayload(): array
    {
        return [
            'va_number' => $this->vaNumber,
        ];
    }
}
