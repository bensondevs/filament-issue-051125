<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class AssessmentQuestionOption extends Model
{
    use HasTranslations;

    public array $translatable = ['text'];

    public function question(): BelongsTo
    {
        return $this->belongsTo(AssessmentQuestion::class, 'assessment_question_id');
    }

    public function values(): HasMany
    {
        return $this->hasMany(QuestionOptionValue::class, 'question_option_id');
    }

    public function asSelectOption(): array
    {
        return [$this->getKey() => $this->key . '. ' . $this->text];
    }

    public function getSpectrumValue(Spectrum $spectrum): ?int
    {
        return $this->values->where('spectrum_id', $spectrum->getKey())
            ->first()
            ?->value;
    }

    public function isOther(): bool
    {
        return boolval($this->is_other);
    }
}
