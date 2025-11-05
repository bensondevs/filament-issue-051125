<?php

namespace App\Enums\Midtrans;

use App\Enums\Concerns\EnumExtensions;

enum MidtransTransactionStatus: string
{
    use EnumExtensions;

    case Settlement = 'settlement';
    case Deny = 'deny';
    case Capture = 'capture';
    case Pending = 'pending';

    public function isSettlement(): bool
    {
        return $this->is(MidtransTransactionStatus::Settlement);
    }

    public function isDeny(): bool
    {
        return $this->is(MidtransTransactionStatus::Deny);
    }

    public function isCapture(): bool
    {
        return $this->is(MidtransTransactionStatus::Capture);
    }

    public function isPending(): bool
    {
        return $this->is(MidtransTransactionStatus::Pending);
    }
}
