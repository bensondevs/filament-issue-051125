<?php

namespace App\Actions\Purchase;

use App\Actions\Purchase\Contracts\PurchasesProduct;
use App\Models\LeadCapture;
use App\Models\Product;
use App\Models\Purchase;
use App\Services\Midtrans\Parameter\TransactionDetails;
use App\Services\Midtrans\Request\Snap\Transaction;

class PurchaseProduct implements PurchasesProduct
{
    public function __invoke(
        LeadCapture $leadCapture,
        Product $product,
    ): array {
        $purchase = new Purchase;
        $purchase->leadCapture()->associate($leadCapture);
        $purchase->generateMidtransOrderId();
        $purchase->save();

        $transaction = Transaction::make()
            ->setCustomerDetails($leadCapture->getCustomerDetails())
            ->addItemDetailsFromTransactionItem($purchase->addProduct($product))
            ->setTransactionDetails(TransactionDetails::make($purchase->refresh()))
            ->send();

        $purchase->midtrans_redirect_url = $transaction->getRedirectUrl();
        $purchase->midtrans_snap_token = $transaction->getSnapToken();
        $purchase->reminder_at = now()->minute > 30
            ? now()->copy()->addHour()->startOfHour()->addHour()->copy()
            : now()->copy()->addHour()->startOfHour()->copy();
        $purchase->save();

        return $transaction->getResponse();
    }
}
