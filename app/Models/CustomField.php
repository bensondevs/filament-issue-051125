<?php

namespace App\Models;

use App\Enums\CustomFieldType;
use App\Enums\InquirySource;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\IconPosition;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/**
 * @property CustomFieldType $type
 * @property InquirySource $resource
 */
class CustomField extends Model
{
    public function casts(): array
    {
        return [
            'card_number' => 'integer',
            'resource' => InquirySource::class,
            'type' => CustomFieldType::class,
            'options' => 'array',
            'shown_in_api' => 'boolean',
            'shown_in_panel' => 'boolean',
        ];
    }

    public static function ofResourceInquiry(InquirySource $resource, bool $showInApi = true, bool $showInPanel = true): Collection
    {
        return self::query()
            ->where('resource', $resource)
            ->where('shown_in_api', $showInApi)
            ->where('shown_in_panel', $showInPanel)
            ->get();
    }

    public static function ofGenesisInquiry(bool $showInApi = true, bool $showInPanel = true): Collection
    {
        return self::ofResourceInquiry(
            resource: InquirySource::Genesis,
            showInApi: $showInApi,
            showInPanel: $showInPanel,
        );
    }

    public static function ofLimitlessInquiry(bool $showInApi = true, bool $showInPanel = true): Collection
    {
        return self::ofResourceInquiry(
            resource: InquirySource::Limitless,
            showInApi: $showInApi,
            showInPanel: $showInPanel,
        );
    }

    public static function groupByCardNumber(Collection $customFields): Collection
    {
        return $customFields->groupBy('card_number');
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getFieldName(): string
    {
        return 'data.' . $this->getName();
    }

    public function getLabel(): string
    {
        if (blank($this->label)) {
            return str($this->getName())
                ->ucfirst()
                ->replace('_', ' ')
                ->toString();
        }

        return $this->label;
    }

    public function getQuestion(): string
    {
        return filled($this->question)
            ? $this->question
            : $this->getLabel();
    }

    public function getPlaceholder(): ?string
    {
        return $this->placeholder;
    }

    public function getHelperText(): ?string
    {
        return $this->helper_text;
    }

    public function isRequired(): bool
    {
        return boolval($this->required);
    }

    public function getOptions(): ?array
    {
        if (! $this->hasOptions()) {
            return null;
        }

        if (! is_array($this->options)) {
            return [];
        }

        return $this->options;
    }

    public function asSelectOption(): array
    {
        return collect($this->getOptions())
            ->mapWithKeys(fn (array $option) => [$option['value'] => $option['label'] ?? $option['value']])
            ->all();
    }

    public function hasOptions(): bool
    {
        return $this->type->hasOptions();
    }

    public function shownInApi(): bool
    {
        return boolval($this->shown_in_api);
    }

    public function getValidationRules(): array
    {
        return array_filter([
            $this->isRequired() ? 'required' : 'nullable',
            $this->type->is(CustomFieldType::NumericInput) ? 'numeric' : 'string',
            $this->hasOptions() ? Rule::in(array_keys($this->getOptions())) : null,
            $this->type->is(CustomFieldType::EmailInput) ? 'email' : null,
        ]);
    }

    public function shownInPanel(): bool
    {
        return boolval($this->shown_in_panel);
    }

    public function asFilamentFormField(): Field
    {
        $name = $this->getFieldName();

        $field = match ($this->type) {
            CustomFieldType::TextInput => TextInput::make($name),
            CustomFieldType::NumericInput => TextInput::make($name)->numeric(),
            CustomFieldType::EmailInput => TextInput::make($name)->email(),
            CustomFieldType::PhoneInput => TextInput::make($name)->tel(),
            CustomFieldType::TextArea => Textarea::make($name),
            CustomFieldType::Checkbox => CheckboxList::make($name)->options($this->asSelectOption()),
            CustomFieldType::Radio => Radio::make($name)->options($this->asSelectOption()),
        };

        if ($this->getPlaceholder() and ! $this->hasOptions()) {
            $field = $field->placeholder($this->getPlaceholder());
        }

        return $field->label($this->getQuestion())
            ->helperText($this->getHelperText())
            ->required($this->isRequired());
    }

    public function asFilamentTableColumn(): Column
    {
        $name = $this->getFieldName();

        $column = match ($this->type) {
            CustomFieldType::NumericInput => TextColumn::make($name)
                ->numeric()
                ->sortable(),
            CustomFieldType::EmailInput => TextColumn::make($name)
                ->icon('heroicon-o-envelope')
                ->searchable(),
            CustomFieldType::PhoneInput => TextColumn::make($name)
                ->icon('heroicon-o-device-phone-mobile')
                ->iconPosition(IconPosition::Before)
                ->searchable(),
            CustomFieldType::TextArea => TextColumn::make($name)
                ->wrap()
                ->words(12)
                ->searchable(),
            CustomFieldType::Checkbox => TextColumn::make($name)
                ->listWithLineBreaks()
                ->bulleted()
                ->searchable(),
            default => TextColumn::make($name),
        };

        return $column->label($this->getLabel())
            ->description($this->getQuestion(), position: 'above')
            ->toggleable();
    }

    public function asFilamentTableSelectFilter(): ?SelectFilter
    {
        if (! $this->hasOptions()) {
            return null;
        }

        return SelectFilter::make($this->getName())
            ->options($this->getOptions())
            ->multiple();
    }
}
