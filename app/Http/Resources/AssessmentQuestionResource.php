<?php

namespace App\Http\Resources;

use App\Models\AssessmentQuestion;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AssessmentQuestion
 */
class AssessmentQuestionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->getKey(),
            'number' => $this->number,
            'question' => [
                'en' => $this->getTranslation('question', 'en'),
                'id' => $this->getTranslation('question', 'id'),
            ],
            'helper_text' => [
                'en' => $this->getTranslation('helper_text', 'en'),
                'id' => $this->getTranslation('helper_text', 'id'),
            ],
            'type' => $this->getType()->getName(),
            'options' => $this->when(
                $this->typeIsMultipleChoice(),
                $this->getSelectableOptions(),
            ),
        ];
    }
}
