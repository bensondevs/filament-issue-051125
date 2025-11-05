<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionOptionValue extends Model
{
    public function questionOption(): BelongsTo
    {
        return $this->belongsTo(AssessmentQuestionOption::class);
    }

    public function spectrum(): BelongsTo
    {
        return $this->belongsTo(Spectrum::class);
    }
}
