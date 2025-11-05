<?php

namespace App\Http\Controllers\Api;

use App\Actions\Purchase\Contracts\PurchasesProduct;
use App\Enums\Midtrans\MidtransFraudStatus;
use App\Enums\Midtrans\MidtransTransactionStatus;
use App\Events\Purchase\PaymentReceived;
use App\Http\Controllers\Api\Concerns\ReturnsJsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Midtrans\MidtransRequest;
use App\Http\Requests\Purchase\PurchaseRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class PurchaseController extends Controller
{
    use ReturnsJsonResponse;

    public function products(): JsonResponse
    {
        $collection = ProductResource::collection(Product::all());

        return response()->json($collection);
    }

    public function purchase(
        PurchaseRequest $request,
        PurchasesProduct $purchasesProduct,
    ): JsonResponse {
        $response = $purchasesProduct(
            leadCapture: $request->getLeadCapture(),
            product: $request->getProduct(),
        );

        return response()->json($response);
    }

    public function handleNotification(MidtransRequest $request): JsonResponse
    {
        $payload = $request->getMidtransPayload();

        $orderId = $payload['order_id'] ?? null;
        $purchase = Purchase::findByMidtransOrderId($orderId)?->load(['leadCapture']);

        if (! $purchase instanceof Purchase) {
            return $this->responseJsonNotFound([
                'message' => 'Purchase not found.',
                'payload' => $payload,
            ]);
        }

        $transactionStatus = $payload['transaction_status'] ?? null;
        $transactionStatus = MidtransTransactionStatus::find($transactionStatus);

        if (blank($transactionStatus)) {
            return $this->responseJsonNotFound([
                'message' => 'Transaction status not found.',
                'payload' => $payload,
            ]);
        }

        return match (true) {
            $transactionStatus->isSettlement() => $this->handleSettlement($purchase, $payload),
            $transactionStatus->isCapture() => $this->handleCapture($purchase, $payload),
            $transactionStatus->isDeny() => $this->handleDeny($purchase, $payload),
            $transactionStatus->isPending() => $this->handlePending($purchase, $payload),
            default => $this->responseJsonNotModified([
                'message' => 'Unhandled status of ' . $transactionStatus->getName(),
                'payload' => $payload,
            ]),
        };
    }

    private function handleSettlement(Purchase $purchase, array $payload): JsonResponse
    {
        $paymentReceivedAt = Carbon::parse(
            time: $payload['settlement_time'] ?? null,
            timezone: 'Asia/Jakarta',
        );

        $purchase->recordPaymentReceived($paymentReceivedAt);

        event(new PaymentReceived($purchase));

        activity()->performedOn($purchase)
            ->withProperties(['payload' => $payload])
            ->log('Payment received.');

        return $this->responseJsonOk();
    }

    private function handleCapture(Purchase $purchase, array $payload): JsonResponse
    {
        $paymentType = $payload['payment_type'] ?? null;

        if ($paymentType !== 'credit_card') {
            activity()->performedOn($purchase)
                ->withProperties(['payload' => $payload])
                ->log('Payment is captured but, no action is taken. Payment type is not "credit_card".');

            return $this->responseJsonOk([
                'message' => 'Request success but, no action is taken.',
                'payload' => $payload,
            ]);
        }

        $fraudStatus = $payload['fraud_status'] ?? 'deny';
        $fraudStatus = MidtransFraudStatus::find($fraudStatus);

        if ($fraudStatus->isChallenge()) {
            activity()->performedOn($purchase)
                ->withProperties(['payload' => $payload])
                ->log('Challenge has been started. Fraud status is "Challenge"');

            return $this->responseJsonOk([
                'message' => 'The payment is challenged. The merchant should take action to verify the payment.',
                'payload' => $payload,
            ]);
        } elseif ($fraudStatus->isDeny()) {
            activity()->performedOn($purchase)
                ->withProperties(['payload' => $payload])
                ->log('Fraud has been detected by Midtrans.');

            return $this->responseJsonOk(['message' => 'Fraud has been detected by Midtrans. Payment is denied.']);
        }

        activity()->performedOn($purchase)
            ->withProperties(['payload' => $payload])
            ->log('Payment captured.');

        return $this->responseJsonOk();
    }

    private function handleDeny(Purchase $purchase, array $payload): JsonResponse
    {
        $purchase->recordPaymentDenied(now());

        activity()->performedOn($purchase)
            ->withProperties(['payload' => $payload])
            ->log('Payment is denied.');

        return $this->responseJsonOk([
            'message' => 'Purchase payment has been denied.',
            'payload' => $payload,
        ]);
    }

    private function handlePending(Purchase $purchase, array $payload): JsonResponse
    {
        activity()->performedOn($purchase)
            ->withProperties(['payload' => $payload])
            ->log('Payment is pending.');

        return $this->responseJsonOk([
            'message' => 'Purchase is not yet updated, because payment is pending.',
            'payload' => $payload,
        ]);
    }
}
