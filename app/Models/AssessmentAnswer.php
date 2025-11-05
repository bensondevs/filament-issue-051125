<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property ?string $answer
 */
class AssessmentAnswer extends Pivot
{
    /**
     * Toggle the incrementing input for the assessment answers.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * Toggle timestamps input for the assessment answers.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Determine the table name of the model.
     *
     * @var string
     */
    public $table = 'assessment_answers';

    /**
     * Load lead capture relationship.
     */
    public function leadCapture(): BelongsTo
    {
        return $this->belongsTo(LeadCapture::class);
    }

    /**
     * Load assessment question relationship.
     */
    public function assessmentQuestion(): BelongsTo
    {
        return $this->belongsTo(AssessmentQuestion::class);
    }

    public function assessmentQuestionOption(): BelongsTo
    {
        return $this->belongsTo(AssessmentQuestionOption::class);
    }

    public function getAnswer(): string
    {
        return $this->answer ?? '-';
    }
}
