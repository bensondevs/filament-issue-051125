<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class FreeTextItem extends Data
{
    public function __construct(
        public ?string $id = null,
        public ?string $en = null,
    ) {}

    public function asApiPayload(): array
    {
        return [
            'id' => $this->id,
            'en' => $this->en,
        ];
    }
}
