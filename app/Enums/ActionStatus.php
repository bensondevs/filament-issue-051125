<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;

enum ActionStatus: string
{
    use EnumExtensions;

    case Open = 'open';
    case EmailSent = 'email_sent';
    case TextChatSent = 'text_chat_sent';

    case Closed = 'closed';

    public function getColor(): string
    {
        return match ($this) {
            self::Open => 'info',
            self::Closed => 'success',
            default => 'warning',
        };
    }
}
