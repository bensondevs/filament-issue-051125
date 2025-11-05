<?php

namespace App\Support;

class AvatarUrlGenerator
{
    public static function fromName(string $name): string
    {
        return 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&bold=true';
    }
}
