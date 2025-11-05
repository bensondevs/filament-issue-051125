<?php

namespace App\Events\Midtrans;

use App\Events\Midtrans\Concerns\HasMidtransPayload;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MidtransEvent
{
    use Dispatchable;
    use HasMidtransPayload;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(public array $payload) {}
}
