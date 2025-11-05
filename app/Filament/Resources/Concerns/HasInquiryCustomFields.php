<?php

namespace App\Filament\Resources\Concerns;

use App\Enums\InquirySource;
use App\Models\CustomField;
use Illuminate\Database\Eloquent\Collection;

trait HasInquiryCustomFields
{
    abstract protected static function getCustomFieldResource(): InquirySource;

    protected static function getCustomFields(): Collection
    {
        return once(
            fn () => CustomField::query()
                ->where('custom_fields.resource', self::getCustomFieldResource())
                ->where('custom_fields.shown_in_panel', true)
                ->get(),
        );
    }

    private static function getInquiryFormFields(): array
    {
        return self::getCustomFields()
            ->map(fn (CustomField $customField) => $customField->asFilamentFormField())
            ->filter()
            ->all();
    }

    private static function getInquiryCustomColumns(): array
    {
        return self::getCustomFields()
            ->map(fn (CustomField $customField) => $customField->asFilamentTableColumn())
            ->filter()
            ->all();
    }

    private static function getInquiryCustomFilters(): array
    {
        return self::getCustomFields()
            ->map(fn (CustomField $customField) => $customField->asFilamentTableSelectFilter())
            ->filter()
            ->all();
    }
}
