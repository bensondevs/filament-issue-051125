<?php

namespace App\Http\Controllers\Webhook;

use App\Events\Midtrans\Concerns\HasMidtransPayload;
use App\Events\Midtrans\TransactionCaptured;
use App\Events\Midtrans\TransactionDenied;
use App\Events\Midtrans\TransactionPending;
use App\Events\Midtrans\TransactionSettled;
use App\Events\Midtrans\TransactionWebhookHandled;
use App\Events\Midtrans\TransactionWebhookReceived;
use App\Http\Controllers\Controller;
use App\Http\Requests\Midtrans\MidtransRequest;

class MidtransController extends Controller
{
    use HasMidtransPayload;

    protected ?array $payload = [];

    public function __invoke(MidtransRequest $request): void
    {
        $this->payload = $request->getMidtransPayload();

        dispatch(new TransactionWebhookReceived($this->payload));

        match ($this->getTransactionStatus()) {
            'capture' => dispatch(new TransactionCaptured($this->payload)),
            'settlement' => dispatch(new TransactionSettled($this->payload)),
            'pending' => dispatch(new TransactionPending($this->payload)),
            default => dispatch(new TransactionDenied($this->payload)),
        };

        dispatch(new TransactionWebhookHandled($this->payload));
    }
}
