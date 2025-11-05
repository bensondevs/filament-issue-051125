<?php

namespace App\Enums\Midtrans;

use App\Enums\Concerns\EnumExtensions;

enum MidtransFraudStatus: string
{
    use EnumExtensions;

    case Accept = 'accept';
    case Deny = 'deny';
    case Challenge = 'challenge';

    public function isAccept(): bool
    {
        return $this->is(MidtransFraudStatus::Accept);
    }

    public function isDeny(): bool
    {
        return $this->is(MidtransFraudStatus::Deny);
    }

    public function isChallenge(): bool
    {
        return $this->is(MidtransFraudStatus::Challenge);
    }
}
