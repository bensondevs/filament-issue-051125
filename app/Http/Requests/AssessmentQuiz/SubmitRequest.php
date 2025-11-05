<?php

namespace App\Http\Requests\AssessmentQuiz;

use App\Http\Requests\Concerns\AuthenticatesOfficialSites;
use App\Http\Requests\Concerns\HasAssessmentCampaignInput;
use App\Http\Requests\Concerns\HasLeadDataInput;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SubmitRequest extends FormRequest
{
    use AuthenticatesOfficialSites;
    use HasAssessmentCampaignInput;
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
        return [
            'assessment_answers' => ['required', 'array'],
            'locale' => ['nullable', 'string', 'in:en,id'],
        ];
    }

    /**
     * Get captured lead data.
     */
    public function capturedLeadData(): array
    {
        return array_merge($this->leadDataInput(), ['direct' => false]);
    }

    /**
     * Get captured assessment answers.
     */
    public function assessmentAnswers(): array
    {
        return $this->input('assessment_answers', []);
    }

    /**
     * Get input locale.
     */
    public function getInputLocale(): ?string
    {
        $locale = $this->str('locale', 'id')
            ->lower()
            ->toString();

        return in_array($locale, ['en', 'id']) ? $locale : 'en';
    }
}
