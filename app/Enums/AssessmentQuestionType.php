<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;

enum AssessmentQuestionType: string
{
    use EnumExtensions;

    case ShortText = 'free_text';

    case Email = 'email';

    case NumericInput = 'numeric_input';

    case RadioMultipleChoice = 'radio_multiple_choice';

    case CheckboxMultipleSelect = 'checkbox_multiple_select';
}
