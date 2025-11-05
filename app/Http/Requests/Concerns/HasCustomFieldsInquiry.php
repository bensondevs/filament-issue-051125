<?php

namespace App\Http\Requests\Concerns;

use App\Enums\InquirySource;
use App\Models\CustomField;

trait HasCustomFieldsInquiry
{
    public function getCustomFieldsInquiryRules(InquirySource $resource): array
    {
        return CustomField::ofResourceInquiry($resource)
            ->mapWithKeys(fn (CustomField $customField) => [
                $customField->getName() => $customField->getValidationRules(),
            ])
            ->all();
    }
}
