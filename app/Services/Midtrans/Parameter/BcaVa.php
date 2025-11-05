<?php

namespace App\Services\Midtrans\Parameter;

use Spatie\LaravelData\Data;

class BcaVa extends Data
{
    public function __construct(
        public ?string $vaNumber = null,
        public ?string $subCompanyCode = null,
        public ?FreeText $freeText = null,
    ) {
        //
    }

    public function asApiPayload(): array
    {
        return [
            'va_number' => $this->vaNumber,
            'sub_company_code' => $this->subCompanyCode,
            'free_text' => $this->freeText?->asApiPayload(),
        ];
    }
}
