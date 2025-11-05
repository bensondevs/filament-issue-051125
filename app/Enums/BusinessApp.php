<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;

enum BusinessApp: string
{
    use EnumExtensions;

    case Messaging = 'messaging';
    case Spreadsheets = 'spreadsheets';
    case ProjectManagement = 'project_management';
    case POS = 'pos_system';
    case CRM = 'crm';
    case Accounting = 'accounting_software';
    case None = 'no_tools_yet';
    case Other = 'other';

    public function getName(): string
    {
        return match ($this) {
            self::Messaging => 'WhatsApp / Email',
            self::Spreadsheets => 'Google Sheets / Excel',
            self::ProjectManagement => 'Trello / ClickUp / Notion / Asana',
            self::POS => 'POS system',
            self::CRM => 'CRM',
            self::Accounting => 'Accounting Software',
            self::None => 'No tools yet',
            self::Other => 'Other (please specify)',
        };
    }
}
