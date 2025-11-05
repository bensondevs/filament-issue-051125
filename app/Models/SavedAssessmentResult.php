<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * @property array $assessment_results
 * @property CarbonInterface $created_at
 *
 * @note This model is used for storing the results of the saved assessment from the TEST SUITE
 * @note Do not use this for storing the data from the actual assessment
 */
class SavedAssessmentResult extends Model
{
    public function casts(): array
    {
        return [
            'assessment_results' => 'array',
        ];
    }

    public function getRepeaterItemLabel(): string
    {
        return $this->getKey() . ' - ' . $this->created_at?->format('d M Y H:i');
    }

    public function asSimulationQuizResponses(): array
    {
        $responses = [];

        foreach ($this->assessment_results as $response) {
            $questionId = $response['question_id'];

            $responses[$questionId] = $response['answer'];

            if (filled($response['value_for_other'] ?? null)) {
                $key = $questionId . AssessmentQuestion::getOtherOptionInputNameSuffix();
                $responses[$key] = $response['value_for_other'];
            }
        }

        $responses['id'] = $this->getKey();
        $responses['created_at'] = $this->created_at?->format('d M Y H:i');

        return [$this->getKey() => $responses];
    }
}
