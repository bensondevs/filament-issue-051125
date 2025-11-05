<?php

namespace App\Http\Resources;

use App\Models\CustomField;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin CustomField
 */
class CustomFieldResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'card_number' => $this->card_number,
            'name' => $this->getName(),
            'label' => $this->getLabel(),
            'question' => $this->getQuestion(),
            'placeholder' => $this->getPlaceholder(),
            'helper_text' => $this->getHelperText(),
            'required' => $this->isRequired(),
            'options' => $this->getOptions(),
            'type' => $this->type,
        ];
    }
}
