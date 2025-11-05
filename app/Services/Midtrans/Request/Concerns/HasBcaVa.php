<?php

namespace App\Services\Midtrans\Request\Concerns;

use App\Services\Midtrans\Parameter\BcaVa;
use App\Services\Midtrans\Parameter\FreeText;

trait HasBcaVa
{
    public function getBcaVa(): ?BcaVa
    {
        return $this->bcaVa;
    }

    public function setBcaVa(BcaVa $bcaVa): static
    {
        $this->bcaVa = $bcaVa;

        return $this;
    }

    public function setBcaVaAttributes(
        ?string $vaNumber = null,
        ?string $subCompanyCode = null,
        ?FreeText $freeText = null,
    ): static {
        return $this->setBcaVa(new BcaVa(
            vaNumber: $vaNumber,
            subCompanyCode: $subCompanyCode,
            freeText: $freeText,
        ));
    }
}
