<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;

enum BusinessAge: string
{
    use EnumExtensions;

    case LessThan6Months = 'less_than_6_months';
    case SixToTwelveMonths = '6_to_12_months';
    case OneToThreeYears = '1_to_3_years';
    case ThreeToFiveYears = '3_to_5_years';
    case MoreThan5Years = 'more_than_5_years';

    public function getName(): string
    {
        return match ($this) {
            self::LessThan6Months => 'Less than 6 months',
            self::SixToTwelveMonths => '6–12 months',
            self::OneToThreeYears => '1–3 years',
            self::ThreeToFiveYears => '3–5 years',
            self::MoreThan5Years => 'More than 5 years',
        };
    }
}
