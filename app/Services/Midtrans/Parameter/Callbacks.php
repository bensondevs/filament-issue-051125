<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class Callbacks extends Data
{
    public function __construct(
        public ?string $finish = null,
        public ?string $error = null,
    ) {}

    public function asApiPayload(): array
    {
        return [
            'finish' => $this->finish,
            'error' => $this->error,
        ];
    }
}
