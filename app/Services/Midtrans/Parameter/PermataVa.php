<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class PermataVa extends Data
{
    public function __construct(
        public ?string $vaNumber = null,
        public ?string $recipientName = null,
    ) {}

    public function asApiPayload(): array
    {
        return [
            'va_number' => $this->vaNumber,
            'recipient_name' => $this->recipientName,
        ];
    }
}
