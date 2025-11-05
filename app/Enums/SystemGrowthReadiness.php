<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;

enum SystemGrowthReadiness: string
{
    use EnumExtensions;

    case Ready = 'ready';
    case Maybe = 'maybe';
    case NotReady = 'not_ready';
    case Unsure = 'unsure';

    public function getName(): string
    {
        return match ($this) {
            self::Ready => 'Yes, we’re ready',
            self::Maybe => 'Maybe, but there are gaps',
            self::NotReady => 'No, not really',
            self::Unsure => 'Not sure',
        };
    }
}
