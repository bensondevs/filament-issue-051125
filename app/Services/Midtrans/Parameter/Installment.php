<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class Installment extends Data
{
    public function __construct(
        public ?bool $required = null,
        public ?array $terms = null,
    ) {
        //
    }

    public function asApiPayload(): array
    {
        return [
            'required' => $this->required,
            'terms' => $this->terms,
        ];
    }
}
