<?php

namespace App\Actions\LeadCapture;

use App\Actions\LeadCapture\Contracts\SavesLeadCapture;
use App\Models\LeadCapture;

class SaveLeadCapture implements SavesLeadCapture
{
    /**
     * Perform the save lead capture action.
     */
    public function __invoke(array $leadCaptureData): LeadCapture
    {
        $capture = new LeadCapture;
        $capture->email = $leadCaptureData['email'] ?? null;
        $capture->name = $leadCaptureData['name'] ?? null;
        $capture->address_line_1 = $leadCaptureData['address_line_1'] ?? null;
        $capture->address_line_2 = $leadCaptureData['address_line_2'] ?? null;
        $capture->city = $leadCaptureData['city'] ?? null;
        $capture->state_province_region = $leadCaptureData['state_province_region'] ?? null;
        $capture->postal_code = $leadCaptureData['postal_code'] ?? null;
        $capture->country = $leadCaptureData['country'] ?? null;
        $capture->phone_number = $leadCaptureData['phone_number'] ?? null;
        $capture->role_in_business = $leadCaptureData['role_in_business'] ?? null;
        $capture->other_role_in_business = $leadCaptureData['other_role_in_business'] ?? null;
        $capture->business_age = $leadCaptureData['business_age'] ?? null;
        $capture->industry = $leadCaptureData['industry'] ?? null;
        $capture->other_industry = $leadCaptureData['other_industry'] ?? null;
        $capture->business_size = $leadCaptureData['business_size'] ?? null;
        $capture->business_operational_challenges = $leadCaptureData['business_operational_challenges'] ?? null;
        $capture->system_growth_readiness = $leadCaptureData['system_growth_readiness'] ?? null;
        $capture->worked_with_consultant = $leadCaptureData['worked_with_consultant'] ?? null;
        $capture->inquiry_source = $leadCaptureData['inquiry_source'] ?? null;
        $capture->direct = $leadCaptureData['direct'] ?? false;
        $capture->save();

        return $capture;
    }
}
