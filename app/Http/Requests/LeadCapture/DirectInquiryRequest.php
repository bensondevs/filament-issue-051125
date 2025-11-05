<?php

namespace App\Http\Requests\LeadCapture;

use App\Http\Requests\Concerns\AuthenticatesOfficialSites;
use App\Http\Requests\Concerns\HasLeadDataInput;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DirectInquiryRequest extends FormRequest
{
    use AuthenticatesOfficialSites;
    use HasLeadDataInput;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->isComingFromOfficialSites();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return $this->leadDataInputRules();
    }
}
