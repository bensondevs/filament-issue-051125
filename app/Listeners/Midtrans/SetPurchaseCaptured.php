<?php

namespace App\Listeners\Midtrans;

use App\Events\Midtrans\TransactionCaptured;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SetPurchaseCaptured implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(TransactionCaptured $event): void
    {
        //
    }
}
