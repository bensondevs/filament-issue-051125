<?php

namespace App\Http\Requests\Concerns;

use App\Enums\BusinessAge;
use App\Enums\BusinessSize;
use App\Enums\Industry;
use App\Enums\RoleInBusiness;
use App\Enums\SystemGrowthReadiness;
use App\Enums\WorkedWithConsultant;
use Illuminate\Validation\Rule;

trait HasLeadDataInput
{
    /**
     * Get lead data input rules.
     *
     * @return array[]
     */
    public function leadDataInputRules(): array
    {
        return [
            'address_line_1' => ['nullable', 'string'],
            'address_line_2' => ['nullable', 'string'],
            'business_age' => ['required', Rule::enum(BusinessAge::class)],
            'business_operational_challenges' => ['nullable', 'string'],
            'business_size' => ['required', Rule::enum(BusinessSize::class)],
            'city' => ['nullable', 'string'],
            'country' => ['nullable', 'string'],
            'email' => ['required', 'email'],
            'name' => ['required', 'string'],
            'industry' => ['required', Rule::enum(Industry::class)],
            'other_industry' => ['nullable', 'string'],
            'other_role_in_business' => ['nullable', 'string'],
            'phone_number' => ['nullable', 'string'],
            'postal_code' => ['nullable', 'string'],
            'role_in_business' => ['required', Rule::enum(RoleInBusiness::class)],
            'state_province_region' => ['nullable', 'string'],
            'system_growth_readiness' => ['required', Rule::enum(SystemGrowthReadiness::class)],
            'worked_with_consultant' => ['required', Rule::enum(WorkedWithConsultant::class)],
        ];
    }

    /**
     * Get lead data input.
     */
    public function leadDataInput(): array
    {
        $attributes = array_keys($this->leadDataInputRules());

        $input = $this->only($attributes);
        $input['direct'] = true;

        return $input;
    }
}
