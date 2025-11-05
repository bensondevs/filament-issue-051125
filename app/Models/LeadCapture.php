<?php

namespace App\Models;

use App\Enums\AssessmentQuestionType;
use App\Enums\Industry;
use App\Enums\InquirySource;
use App\Enums\RoleInBusiness;
use App\Models\Concerns\HasHashId;
use App\Models\Concerns\SpreadsheetRecorder;
use App\Models\Contracts\SpreadsheetRecord;
use App\Services\Midtrans\Parameter\CustomerDetails;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @method Builder unappendedIntoSpreadsheet()
 *
 * @property ?string $email
 * @property ?string $first_name
 * @property ?string $last_name
 * @property ?string $address_line_1
 * @property ?string $address_line_2
 * @property ?string $city
 * @property ?string $state_province_region
 * @property ?string $postal_code
 * @property ?string $country
 * @property ?string $phone_number
 * @property ?string $google_sheet_id
 * @property ?string $google_sheet_cell
 * @property ?CarbonInterface $created_at
 * @property ?CarbonInterface $updated_at
 * @property ?CarbonInterface $deleted_at
 * @property ?bool $direct
 * @property ?RoleInBusiness $role_in_business
 * @property ?string $other_role_in_business
 * @property ?Industry $industry
 * @property ?string $other_industry
 * @property ?string $name
 * @property Collection<int, AssessmentAnswer> $assessmentAnswers
 * @property ?array $free_assessment_results
 * @property InquirySource $inquiry_source
 * @property ?string $paid_assessment_results
 * @property string $locale
 * @property CarbonInterface $viewed_free_assessment_results_at
 */
class LeadCapture extends Model implements SpreadsheetRecord
{
    use HasFactory;
    use HasHashId;
    use SoftDeletes;
    use SpreadsheetRecorder;

    public function casts(): array
    {
        return [
            'business_used_apps' => 'array',
            'direct' => 'boolean',
            'free_assessment_results' => 'array',
            'viewed_free_assessment_results_at' => 'datetime',
            'show_review' => 'boolean',
        ];
    }

    public static function assessmentFillableFields(): array
    {
        return [
            'name',
            'email',
            'role_in_business',
            'industry',
            'business_age',
            'business_size',
            'system_growth_readiness',
            'worked_with_consultant',
            'business_used_apps',
            'business_operational_challenges',
            'total_active_employees',
            'average_manual_hours_per_week',
            'effective_work_hours_per_week',
            'average_monthly_salary_idr',
            'potential_automation_reduction_percentage',
        ];
    }

    public function assessmentAnswers(): HasMany
    {
        return $this->hasMany(AssessmentAnswer::class);
    }

    public function latestPurchase(): HasOne
    {
        return $this->hasOne(Purchase::class)->latest();
    }

    public function spreadsheetId(): string
    {
        return config('services.google.spreadsheets.lead_capture.id');
    }

    public function spreadsheetName(): string
    {
        return config('services.google.spreadsheets.lead_capture.name');
    }

    public function asSpreadsheetRow(): array
    {
        $assessmentAnswers = $this->assessmentAnswers ?? $this->assessmentAnswers()->get();

        return [
            $this->email ?? '-',
            $this->first_name ?? '-',
            $this->last_name ?? '-',
            $this->address_line_1 ?? '-',
            $this->address_line_2 ?? '-',
            $this->city ?? '-',
            $this->state_province_region ?? '-',
            $this->postal_code ?? '-',
            $this->country ?? '-',
            $this->phone_number ?? '-',
            $assessmentAnswers->map(function (AssessmentAnswer $assessmentAnswer): string {
                $question = $assessmentAnswer->assessmentQuestion instanceof AssessmentQuestion
                    ? $assessmentAnswer->assessmentQuestion
                    : $assessmentAnswer->assessmentQuestion()->first();

                $contentLine = 'Q: ' . $question->question;
                $contentLine .= PHP_EOL;

                $answerContent = match ($question->getType()) {
                    AssessmentQuestionType::ShortText => $assessmentAnswer->answer,
                    AssessmentQuestionType::RadioMultipleChoice => $question->configurations['options'][$assessmentAnswer->answer] ?? $assessmentAnswer->answer,
                };
                $contentLine .= 'A: ' . $answerContent;

                return $contentLine;
            })->implode(PHP_EOL . PHP_EOL),
        ];
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getFirstName(): string
    {
        $name = $this->getName();

        return explode(' ', $name)[0] ?? $name;
    }

    public function getLastName(): string
    {
        $name = $this->getName();

        $explode = explode(' ', $name);

        return $explode[array_key_last($explode)] ?? $name;
    }

    public function getFullAddress(): string
    {
        return $this->address_line_1 . ' ' . $this->address_line_2;
    }

    public function getRoleInBusiness(): string
    {
        $roleInBusiness = $this->role_in_business;

        return match (true) {
            RoleInBusiness::Other->is($roleInBusiness) => $this->other_role_in_business,
            boolval(RoleInBusiness::find($roleInBusiness)) => $roleInBusiness?->getName(),
            default => $roleInBusiness,
        };
    }

    public function getIndustry(): string
    {
        $industry = $this->industry;

        return match (true) {
            Industry::Other->is($industry) => $this->other_industry,
            default => $industry?->getName() ?? '',
        };
    }

    public function getCustomerDetails(): CustomerDetails
    {
        return new CustomerDetails(
            email: $this->email,
            firstName: $this->getFirstName(),
            phone: $this->phone_number ?? '+6280000000',
            lastName: $this->getLastName(),
        );
    }

    public function getLocale(): string
    {
        return $this->locale ?? 'en';
    }
}
