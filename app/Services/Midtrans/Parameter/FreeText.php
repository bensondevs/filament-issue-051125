<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class FreeText extends Data
{
    /**
     * @param  array<FreeTextItem>|null  $inquiry
     * @param  array<FreeTextItem>|null  $payment
     */
    public function __construct(
        public ?array $inquiry = null,
        public ?array $payment = null,
    ) {}

    public function asApiPayload(): array
    {
        return [
            'inquiry' => array_map(
                fn (FreeTextItem $item) => $item->asApiPayload(),
                $this->inquiry ?? []
            ),
            'payment' => array_map(
                fn (FreeTextItem $item) => $item->asApiPayload(),
                $this->payment ?? []
            ),
        ];
    }
}
