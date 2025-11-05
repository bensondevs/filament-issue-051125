<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;

enum GptModel: string
{
    use EnumExtensions;

    case Gpt35Turbo = 'gpt-3.5-turbo';
    case Gpt35Turbo1106 = 'gpt-3.5-turbo-1106';
    case Gpt35Turbo0125 = 'gpt-3.5-turbo-0125';

    case Gpt4 = 'gpt-4';
    case Gpt4Turbo = 'gpt-4-turbo';
    case Gpt4Turbo2024 = 'gpt-4-2024-04-09';
    case Gpt4o = 'gpt-4o'; // "Omni" model (fast, smart, multimodal)

    public function getName(): string
    {
        return match ($this) {
            self::Gpt35Turbo => 'GPT-3.5 Turbo',
            self::Gpt35Turbo1106 => 'GPT-3.5 Turbo (1106)',
            self::Gpt35Turbo0125 => 'GPT-3.5 Turbo (0125)',
            self::Gpt4 => 'GPT-4',
            self::Gpt4Turbo => 'GPT-4 Turbo',
            self::Gpt4Turbo2024 => 'GPT-4 Turbo (April 2024)',
            self::Gpt4o => 'GPT-4o (Omni)',
        };
    }
}
