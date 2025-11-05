<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;

enum RoleInBusiness: string
{
    use EnumExtensions;

    case Founder = 'founder';
    case DivisionHead = 'division_head';
    case TeamLeader = 'team_leader';
    case Assistant = 'assistant';
    case Other = 'other';

    public function getName(): string
    {
        return match ($this) {
            self::Founder => 'Founder / Owner',
            self::DivisionHead => 'Operational Manager / Head of Division',
            self::TeamLeader => 'Team Leader / Supervisor',
            self::Assistant => 'Admin / Assistant',
            self::Other => 'Other',
        };
    }
}
