<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;

enum ContactMethod: string
{
    use EnumExtensions;

    case Call = 'call';
    case Email = 'email';
    case Whatsapp = 'whatsapp';
}
