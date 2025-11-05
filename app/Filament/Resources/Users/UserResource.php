<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use App\Support\AvatarUrlGenerator;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Squire\Models\Timezone;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string | \UnitEnum | null $navigationGroup = 'Core';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                SpatieMediaLibraryFileUpload::make('avatar')
                    ->collection('avatar')
                    ->image()
                    ->avatar(),
                Grid::make(4)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->required()
                            ->email()
                            ->maxLength(255),
                        TextInput::make('username')
                            ->required(),
                        TextInput::make('title')
                            ->nullable()
                            ->maxLength(255),
                    ]),
                TextInput::make('location')
                    ->required()
                    ->maxLength(255),
                Select::make('timezone')
                    ->selectablePlaceholder(false)
                    ->required()
                    ->searchable()
                    ->default(config('app.timezone'))
                    ->options(
                        fn () => Timezone::all()
                            ->mapWithKeys(fn (Timezone $timezone) => [
                                $timezone->getKey() => $timezone->code,
                            ])
                            ->all(),
                    ),
                Grid::make(3)
                    ->schema([
                        TextInput::make('instagram')
                            ->prefixIcon('heroicon-o-camera')
                            ->prefix('https://www.instagram.com/')
                            ->placeholder('exclolab'),
                        TextInput::make('github')
                            ->prefixIcon('heroicon-o-code-bracket')
                            ->prefix('https://www.github.com/')
                            ->placeholder('exclolab'),
                        TextInput::make('linkedin')
                            ->prefixIcon('heroicon-o-briefcase')
                            ->placeholder('https://www.linkedin.com/in/simeon-bensona-97444a227/'),
                    ]),
                Textarea::make('about')
                    ->rows(5)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('avatar')
                    ->collection('avatar')
                    ->defaultImageUrl(fn (User $record) => AvatarUrlGenerator::fromName($record->name))
                    ->circular(),
                TextColumn::make('name')
                    ->searchable()
                    ->description(fn (User $record) => $record->email),
                TextColumn::make('email')
                    ->searchable()
                    ->hidden(),
                TextColumn::make('title')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('location')
                    ->placeholder('-')
                    ->description(fn (User $record) => $record->timezone ?? config('app.timezone'))
                    ->toggleable(),
                TextColumn::make('timezone')
                    ->default(config('app.timezone'))
                    ->toggleable()
                    ->hidden(),
                TextColumn::make('instagram')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('github')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('linkedin')
                    ->searchable()
                    ->toggleable(),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('changePassword')
                    ->icon('heroicon-o-lock-closed')
                    ->modal()
                    ->modalWidth('sm')
                    ->schema([
                        TextInput::make('password')
                            ->password()
                            ->revealable(),
                    ])
                    ->action(
                        fn (User $record, array $data) => $record->update([
                            'password' => Hash::make($data['password']),
                        ]),
                    )
                    ->visible(
                        fn (User $record): bool => $record->is(auth()->user())
                            || auth()->user()->isUltimateAdmin(),
                    ),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
