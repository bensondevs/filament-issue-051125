<?php

namespace App\Models;

use App\Enums\AssessmentCampaign;
use App\Enums\AssessmentQuestionType;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

/**
 * @property AssessmentQuestionType | string $type
 * @property Collection<int, AssessmentQuestionOption> $options
 */
class AssessmentQuestion extends Model
{
    use HasTranslations;

    public array $translatable = [
        'question',
        'helper_text',
    ];

    public static function findByFilledLeadCaptureField(string $field): ?self
    {
        return self::query()
            ->where('filled_lead_capture_field', $field)
            ->first();
    }

    public function casts(): array
    {
        return [
            'number' => 'integer',
            'type' => AssessmentQuestionType::class,
            'campaign' => AssessmentCampaign::class,
        ];
    }

    public function assessmentCategory(): BelongsTo
    {
        return $this->belongsTo(AssessmentCategory::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(AssessmentQuestionOption::class);
    }

    public function getType(): AssessmentQuestionType
    {
        return $this->type instanceof AssessmentQuestionType
            ? $this->type
            : AssessmentQuestionType::findOrDefault($this->type);
    }

    public function getFilledLeadCaptureField(): ?string
    {
        return $this->filled_lead_capture_field;
    }

    public function typeIsMultipleChoice(): bool
    {
        return $this->getType()->isIn([
            AssessmentQuestionType::RadioMultipleChoice,
            AssessmentQuestionType::CheckboxMultipleSelect,
        ]);
    }

    public function typeIsRadioMultipleChoice(): bool
    {
        return $this->getType()->is(AssessmentQuestionType::RadioMultipleChoice);
    }

    public function typeIsCheckboxMultipleSelect(): bool
    {
        return $this->getType()->is(AssessmentQuestionType::CheckboxMultipleSelect);
    }

    public function typeIsNumeric(): bool
    {
        return $this->getType()->is(AssessmentQuestionType::NumericInput);
    }

    public function typeIsEmail(): bool
    {
        return $this->getType()->is(AssessmentQuestionType::Email);
    }

    public function asFilamentInput(): Field
    {
        $field = match (true) {
            $this->typeIsRadioMultipleChoice() => Radio::make($this->getKey())
                ->label($this->question)
                ->options($this->getOptions())
                ->reactive(),
            $this->typeIsCheckboxMultipleSelect() => CheckboxList::make($this->getKey())
                ->label($this->question)
                ->options($this->getOptions())
                ->reactive(),
            $this->typeIsNumeric() => TextInput::make($this->getKey())
                ->label($this->question)
                ->numeric(),
            $this->typeIsEmail() => TextInput::make($this->getKey())
                ->label($this->question)
                ->email(),
            default => TextInput::make($this->getKey())
                ->label($this->question),
        };

        return $field->required();
    }

    public function asFilamentOtherOptionInput(): Field
    {
        $whenOtherIsSelected = function (Get $get): bool {
            $input = $get($this->getKey());

            if (blank($input)) {
                return false;
            }

            $optionIds = match (true) {
                is_array($input) => $input,
                default => [$input],
            };

            if (blank($optionIds)) {
                return false;
            }

            return AssessmentQuestionOption::query()
                ->whereIn('id', $optionIds)
                ->where('is_other', true)
                ->exists();
        };

        return TextInput::make($this->getKey() . '_value_for_other')
            ->label('Please specify:')
            ->visible($whenOtherIsSelected);
    }

    public static function getOtherOptionInputNameSuffix(): string
    {
        return '_value_for_other';
    }

    public function getOtherOptionInputName(): string
    {
        return $this->getKey() . self::getOtherOptionInputNameSuffix();
    }

    public function getOptions(): array
    {
        if (! $this->typeIsMultipleChoice()) {
            return [];
        }

        return $this->options->sortBy('order')
            ->mapWithKeys(fn (AssessmentQuestionOption $option) => $option->asSelectOption())
            ->all();
    }

    public function getSelectableOptions(): array
    {
        return $this->options->sortBy('order')
            ->map(fn (AssessmentQuestionOption $option) => [
                'id' => $option->getKey(),
                'text' => [
                    'en' => $option->key . '. ' . $option->getTranslation('text', 'en'),
                    'id' => $option->key . '. ' . $option->getTranslation('text', 'id'),
                ],
            ])
            ->all();
    }

    public function hasOtherOption(): bool
    {
        return $this->options
            ->filter(fn (AssessmentQuestionOption $option) => $option->isOther())
            ->isNotEmpty();
    }
}
