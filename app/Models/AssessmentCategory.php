<?php

namespace App\Models;

use Filament\Schemas\Components\Section;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property Collection<int, AssessmentQuestion> $assessmentQuestions
 * @property string $name
 */
class AssessmentCategory extends Model
{
    public function assessmentQuestions(): HasMany
    {
        return $this->hasMany(AssessmentQuestion::class);
    }

    public function asSectionField(bool $collapsed = false, bool $readonly = false): Section
    {
        return Section::make($this->name)
            ->collapsible()
            ->collapsed($collapsed)
            ->schema(fn () => $this->getSectionSchema($readonly));
    }

    public function getSectionSchema(bool $readonly = false): array
    {
        $this->loadMissing(['assessmentQuestions.options']);

        $schema = [];

        foreach ($this->assessmentQuestions as $question) {
            $schema[] = $question->asFilamentInput()->disabled($readonly);

            if (! $question->hasOtherOption()) {
                continue;
            }

            $schema[] = $question->asFilamentOtherOptionInput()->disabled($readonly);
        }

        return $schema;
    }
}
