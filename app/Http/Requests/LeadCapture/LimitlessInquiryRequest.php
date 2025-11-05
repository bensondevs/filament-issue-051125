<?php

namespace App\Http\Requests\LeadCapture;

use App\Enums\InquirySource;
use App\Http\Requests\Concerns\AuthenticatesOfficialSites;
use App\Http\Requests\Concerns\HasCustomFieldsInquiry;
use App\Http\Requests\Concerns\HasEmailInput;
use Illuminate\Foundation\Http\FormRequest;

class LimitlessInquiryRequest extends FormRequest
{
    use AuthenticatesOfficialSites;
    use HasCustomFieldsInquiry;
    use HasEmailInput;

    public function authorize(): bool
    {
        return $this->isComingFromOfficialSites();
    }

    protected function prepareForValidation(): void
    {
        $this->forceLowercaseEmail();
    }

    public function rules(): array
    {
        return $this->getCustomFieldsInquiryRules(
            InquirySource::Limitless,
        );
    }
}
