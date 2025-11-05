<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;

enum Industry: string
{
    use EnumExtensions;

    case CreativeMarketing = 'creative_marketing';
    case ProfessionalServices = 'professional_services';
    case Education = 'education';
    case HealthcareWellness = 'healthcare_wellness';
    case EventsHospitality = 'events_hospitality';
    case MaintenanceCleaning = 'maintenance_cleaning';
    case Retail = 'retail';
    case Other = 'other';

    public function getName(): string
    {
        return match ($this) {
            self::CreativeMarketing => 'Creative & Marketing',
            self::ProfessionalServices => 'Professional Services',
            self::Education => 'Education / Coaching / Training',
            self::HealthcareWellness => 'Healthcare / Wellness',
            self::EventsHospitality => 'Events / Hospitality',
            self::MaintenanceCleaning => 'Maintenance / Cleaning',
            self::Retail => 'Retail / F&B / Distribution',
            self::Other => 'Other (please specify)',
        };
    }
}
