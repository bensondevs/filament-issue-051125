<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;

enum WorkedWithConsultant: string
{
    use EnumExtensions;

    case CurrentlyWorking = 'currently_working';
    case WorkedInPast = 'worked_in_past';
    case Considering = 'considering';
    case Never = 'never';

    public function getName(): string
    {
        return match ($this) {
            self::CurrentlyWorking => 'Yes, currently working with one',
            self::WorkedInPast => 'Yes, but in the past',
            self::Considering => 'No, but I’m considering it',
            self::Never => 'No, never',
        };
    }
}
