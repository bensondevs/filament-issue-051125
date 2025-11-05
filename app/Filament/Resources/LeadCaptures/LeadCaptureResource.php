<?php

namespace App\Filament\Resources\LeadCaptures;

use App\Enums\BusinessAge;
use App\Enums\BusinessSize;
use App\Enums\ConsultationStatus;
use App\Enums\Industry;
use App\Enums\RoleInBusiness;
use App\Enums\SystemGrowthReadiness;
use App\Enums\WorkedWithConsultant;
use App\Filament\Resources\Concerns\HasConsultationFields;
use App\Filament\Resources\Consultations\ConsultationResource;
use App\Filament\Resources\LeadCaptures\Pages\CreateLeadCapture;
use App\Filament\Resources\LeadCaptures\Pages\EditLeadCapture;
use App\Filament\Resources\LeadCaptures\Pages\ListLeadCaptures;
use App\Filament\Resources\LeadCaptures\RelationManagers\AssessmentAnswerRelationManager;
use App\Models\Consultation;
use App\Models\LeadCapture;
use Exception;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LeadCaptureResource extends Resource
{
    use HasConsultationFields;

    protected static ?string $model = LeadCapture::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static string | \UnitEnum | null $navigationGroup = 'Assessment Quiz';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        TextInput::make('name')
                            ->columnSpan(1)
                            ->required(),
                        TextInput::make('email')
                            ->email()
                            ->required(),
                    ]),

                Grid::make(4)
                    ->schema([
                        TextInput::make('role_in_business'),

                        TextInput::make('other_role_in_business')
                            ->visible(fn (Get $get) => RoleInBusiness::Other->is($get('role_in_business'))),

                        TextInput::make('business_age'),

                        TextInput::make('industry'),

                        TextInput::make('other_industry')
                            ->visible(fn ($get) => Industry::Other->is($get('industry'))),

                        TextInput::make('business_size'),

                        Textarea::make('business_operational_challenges')
                            ->columnSpanFull()
                            ->rows(5),
                    ]),

                Grid::make(3)
                    ->schema([
                        TextInput::make('system_growth_readiness'),

                        TextInput::make('business_used_apps'),

                        TextInput::make('worked_with_consultant'),
                    ]),

                Toggle::make('show_review')
                    ->label('Show as review')
                    ->reactive(),

                Textarea::make('review')
                    ->rows(5)
                    ->nullable()
                    ->columnSpanFull()
                    ->visible(fn (Get $get): bool => boolval($get('show_review'))),
            ]);
    }

    /**
     * @throws Exception
     */
    public static function table(Table $table): Table
    {
        return $table
            ->searchable()
            ->columns([
                TextColumn::make('name')
                    ->description(fn (LeadCapture $record) => $record->email)
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('email')
                    ->searchable()
                    ->toggleable()
                    ->hidden(),
                TextColumn::make('viewed_free_assessment_results_at')
                    ->placeholder('Not viewed yet')
                    ->dateTime(format: 'd M Y H:i')
                    ->sortable()
                    ->toggleable(),
                IconColumn::make('generated_paid_report')
                    ->getStateUsing(fn (LeadCapture $leadCapture) => filled($leadCapture->paid_assessment_results))
                    ->icon(fn (?bool $state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                    ->color(fn (?bool $state) => $state ? 'success' : 'danger'),

                TextColumn::make('review')
                    ->placeholder('-')
                    ->wrap()
                    ->grow(false)
                    ->words(20)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                ToggleColumn::make('show_review')
                    ->toggleable(),
                TextColumn::make('city')
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                TextColumn::make('state_province_region')
                    ->label('State/Province/Region')
                    ->searchable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                TextColumn::make('postal_code')
                    ->searchable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                TextColumn::make('country')
                    ->searchable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                TextColumn::make('phone_number')
                    ->searchable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                TextColumn::make('role_in_business')
                    ->searchable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                TextColumn::make('business_age')
                    ->toggleable(),
                TextColumn::make('industry')
                    ->searchable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                TextColumn::make('business_size')
                    ->toggleable(),
                TextColumn::make('business_operational_challenges')
                    ->wrap()
                    ->words(20)
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                TextColumn::make('system_growth_readiness')
                    ->searchable()
                    ->alignCenter()
                    ->toggleable(),
                TextColumn::make('worked_with_consultant')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('role_in_business')
                    ->options(fn (): array => RoleInBusiness::asSelectOptions())
                    ->columnSpan(1),
                SelectFilter::make('business_age')
                    ->options(fn (): array => BusinessAge::asSelectOptions()),
                SelectFilter::make('industry')
                    ->options(fn (): array => Industry::asSelectOptions()),
                SelectFilter::make('business_size')
                    ->options(fn (): array => BusinessSize::asSelectOptions()),
                SelectFilter::make('system_growth_readiness')
                    ->options(fn (): array => SystemGrowthReadiness::asSelectOptions()),
                SelectFilter::make('worked_with_consultant')
                    ->options(fn (): array => WorkedWithConsultant::asSelectOptions()),
            ])
            ->recordActions(ActionGroup::make([
                Action::make('createConsultation')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->modal()
                    ->fillForm(fn (LeadCapture $record) => [
                        'at' => now()->addDay(),
                        'email' => $record->email,
                        'status' => ConsultationStatus::default(),
                    ])
                    ->schema(fn () => self::getConsultationFields())
                    ->action(function (Schema $schema): void {
                        $state = $schema->getState();

                        $consultation = new Consultation;
                        $consultation->at = $state['at'];
                        $consultation->email = $state['email'];
                        $consultation->status = $state['status'];
                        $consultation->save();

                        Notification::make()
                            ->title('Consultation created')
                            ->success()
                            ->actions([
                                Action::make('bringMeThere')
                                    ->url(fn (): string => ConsultationResource::getUrl('edit', ['record' => $consultation])),
                            ])
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ]))
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            AssessmentAnswerRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLeadCaptures::route('/'),
            'create' => CreateLeadCapture::route('/create'),
            'edit' => EditLeadCapture::route('/{record}/edit'),
        ];
    }
}
