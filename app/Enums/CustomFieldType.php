<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;

enum CustomFieldType: string
{
    use EnumExtensions;

    case TextInput = 'text_input';
    case NumericInput = 'numeric_input';
    case EmailInput = 'email_input';
    case PhoneInput = 'phone_input';
    case TextArea = 'textarea';
    case Checkbox = 'checkbox';
    case Radio = 'radio';

    public function hasOptions(): bool
    {
        return $this->isIn([
            CustomFieldType::Checkbox,
            CustomFieldType::Radio,
        ]);
    }
}
