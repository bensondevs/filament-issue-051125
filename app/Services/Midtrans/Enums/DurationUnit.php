<?php

namespace App\Services\Midtrans\Enums;

use App\Enums\Concerns\EnumExtensions;

enum DurationUnit: string
{
    use EnumExtensions;

    case Second = 'second';

    case Minute = 'minute';

    case Hour = 'hour';

    case Day = 'day';
}
