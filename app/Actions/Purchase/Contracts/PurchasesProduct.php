<?php

namespace App\Actions\Purchase\Contracts;

use App\Models\LeadCapture;
use App\Models\Product;

interface PurchasesProduct
{
    public function __invoke(
        LeadCapture $leadCapture,
        Product $product,
    ): array;
}
