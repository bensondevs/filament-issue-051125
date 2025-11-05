<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;

enum BusinessSize: string
{
    use EnumExtensions;

    case Solo = 'solo';
    case TwoToFive = '2_to_5';
    case SixToFifteen = '6_to_15';
    case SixteenToThirty = '16_to_30';
    case MoreThanThirty = 'more_than_30';

    public function getName(): string
    {
        return match ($this) {
            self::Solo => 'Just me (solo)',
            self::TwoToFive => '2–5 people',
            self::SixToFifteen => '6–15 people',
            self::SixteenToThirty => '16–30 people',
            self::MoreThanThirty => 'More than 30 people',
        };
    }
}
