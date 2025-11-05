<?php

namespace App\Filament\Resources\CustomFields;

use App\Enums\CustomFieldType;
use App\Enums\InquirySource;
use App\Filament\Resources\CustomFields\Pages\CreateCustomField;
use App\Filament\Resources\CustomFields\Pages\EditCustomField;
use App\Filament\Resources\CustomFields\Pages\ListCustomFields;
use App\Models\CustomField;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class CustomFieldResource extends Resource
{
    protected static ?string $model = CustomField::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static string | \UnitEnum | null $navigationGroup = 'Inquiries';

    public static function form(Schema $schema): Schema
    {
        $whenFieldHasOptions = fn (Get $get) => CustomFieldType::find($get('type'))?->hasOptions();

        return $schema
            ->components([
                Select::make('resource')
                    ->options(InquirySource::asSelectOptions())
                    ->default(InquirySource::Limitless)
                    ->native(false)
                    ->selectablePlaceholder(false)
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(
                        fn (Get $get, Set $set, ?InquirySource $state) => $set(
                            'card_number',
                            CustomField::query()
                                ->where('resource', InquirySource::findOrDefault($get('resource'))->getKey())
                                ->latest('card_number')
                                ->value('card_number') + 1,
                        ),
                    ),
                TextInput::make('card_number')
                    ->default(
                        CustomField::query()
                            ->where('resource', InquirySource::default()->getKey())
                            ->latest('card_number')
                            ->value('card_number') + 1
                    ),
                Select::make('type')
                    ->options(CustomFieldType::asSelectOptions())
                    ->default(CustomFieldType::TextInput)
                    ->native(false)
                    ->selectablePlaceholder(false)
                    ->reactive(),
                Grid::make(3)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Set $set): void {
                                $state = str($state)
                                    ->lower()
                                    ->replaceMatches('/[^a-z0-9_]+/', '_')
                                    ->replaceMatches('/_{2,}/', '_')
                                    ->trim('_');

                                if (preg_match('/^[0-9]/', $state)) {
                                    $state = '_' . $state;
                                }

                                $set('name', $state);
                            }),
                        TextInput::make('label')
                            ->placeholder(
                                $namePlaceholder = fn (Get $get) => filled($get('name')) ? str($get('name'))
                                    ->lower()
                                    ->ucfirst()
                                    ->replace('_', ' ')
                                    ->toString()
                                    : '',
                            )
                            ->helperText(
                                fn (Get $get) => filled($get('name'))
                                    ? 'Leave this field blank for ' . str($get('name'))
                                        ->lower()
                                        ->ucfirst()
                                        ->replace('_', ' ')
                                        ->toString()
                                    : ''
                            )
                            ->hint('For table column and form input.'),
                        TextInput::make('question')
                            ->live(onBlur: true)
                            ->helperText('Override the label in the front-end side')
                            ->placeholder($namePlaceholder),
                        TextInput::make('placeholder')
                            ->helperText('Hint for the user to answer'),
                        TextInput::make('helper_text')
                            ->helperText('Text shown just like this text'),
                    ]),
                Grid::make(3)
                    ->schema([
                        Checkbox::make('required')
                            ->helperText('Check to make the field mandatory'),
                        Toggle::make('shown_in_api')
                            ->label('Show in API')
                            ->default(true)
                            ->helperText('Enable this to make field addable in the front-end'),
                        Toggle::make('shown_in_panel')
                            ->default(true)
                            ->helperText('Enable this to make field visible in the panel'),
                    ])
                    ->columnSpan(fn (Get $get) => $whenFieldHasOptions($get) ? 1 : 2),
                Repeater::make('options')
                    ->visible($whenFieldHasOptions)
                    ->columns()
                    ->collapsible()
                    ->itemLabel(fn (array $state) => match (true) {
                        filled($state['text'] ?? '') => $state['text'],
                        filled($state['value'] ?? '') => str($state['value'])->lower()->ucfirst()->toString(),
                        default => '',
                    })
                    ->schema([
                        TextInput::make('value')
                            ->required()
                            ->live(onBlur: true)
                            ->helperText('Stored in database and shown in the table')
                            ->afterStateUpdated(
                                fn (Get $get, Set $set, ?string $state) => blank($get('text'))
                                    ? str($set('text', $state))->lower()->ucfirst()->toString()
                                    : null,
                            ),
                        TextInput::make('text')
                            ->required()
                            ->live(onBlur: true)
                            ->helperText('Text shown in the front-end'),
                    ])
                    ->columnSpan(1)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('resource')
                    ->formatStateUsing(fn (InquirySource $state) => $state->getName())
                    ->badge()
                    ->hidden(fn () => filled(InquirySource::find(request()->get('activeTab'))))
                    ->toggleable()
                    ->searchable(),
                TextColumn::make('card_number')
                    ->toggleable()
                    ->searchable(),
                TextColumn::make('name')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->toggleable()
                    ->searchable(),
                TextColumn::make('label')
                    ->searchable()
                    ->placeholder('-')
                    ->getStateUsing(fn (CustomField $field) => $field->getLabel())
                    ->toggleable()
                    ->searchable(),
                TextColumn::make('question')
                    ->searchable()
                    ->placeholder('-')
                    ->getStateUsing(fn (CustomField $field) => $field->getQuestion())
                    ->toggleable()
                    ->searchable(),
                TextColumn::make('placeholder')
                    ->searchable()
                    ->placeholder('-')
                    ->getStateUsing(fn (CustomField $field) => $field->getPlaceholder())
                    ->toggleable()
                    ->searchable(),
                TextColumn::make('helper_text')
                    ->searchable()
                    ->placeholder('-')
                    ->getStateUsing(fn (CustomField $field) => $field->getHelperText())
                    ->toggleable()
                    ->searchable(),
                IconColumn::make('required')
                    ->boolean()
                    ->toggleable()
                    ->searchable(),
                IconColumn::make('shown_in_api')
                    ->boolean()
                    ->toggleable()
                    ->sortable(),
                IconColumn::make('shown_in_panel')
                    ->boolean()
                    ->toggleable()
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->groups([
                Group::make('card_number')
                    ->titlePrefixedWithLabel(false),
            ])
            ->defaultSort('card_number');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCustomFields::route('/'),
            'create' => CreateCustomField::route('/create'),
            'edit' => EditCustomField::route('/{record}/edit'),
        ];
    }
}
