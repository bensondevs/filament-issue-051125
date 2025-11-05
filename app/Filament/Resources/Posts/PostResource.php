<?php

namespace App\Filament\Resources\Posts;

use App\Enums\PostBlockType;
use App\Enums\PostDisplaySite;
use App\Filament\Imports\PostBlockImporter;
use App\Filament\Pages\Settings;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Post;
use Carbon\CarbonInterface;
use Exception;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ImportAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static string|\UnitEnum|null $navigationGroup = 'Blogging';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Post header')
                    ->description('Here you can set the post header of your content')
                    ->icon('heroicon-o-document-text')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Select::make('site')
                            ->options(fn () => PostDisplaySite::asSelectOptions())
                            ->default(PostDisplaySite::default())
                            ->selectablePlaceholder(false)
                            ->preload()
                            ->reactive()
                            ->required()
                            ->searchable(),
                        TextInput::make('read_duration')
                            ->default(5)
                            ->numeric()
                            ->suffix('mins'),
                        Grid::make()
                            ->schema([
                                TextInput::make('title')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(
                                        fn (?string $state, Set $set) => $set(
                                            'slug',
                                            str($state)->slug()->toString(),
                                        ),
                                    )
                                    ->required()
                                    ->helperText(function (?string $state): HtmlString|string {
                                        if (blank($state)) {
                                            return '';
                                        }

                                        $string = str($state);

                                        $charactersCount = $string->length();
                                        $wordsCount = $string->wordCount();

                                        return new HtmlString("$charactersCount characters <br /> $wordsCount words");
                                    }),
                                TextInput::make('subtitle')
                                    ->live(onBlur: true)
                                    ->required()
                                    ->helperText(function (?string $state): HtmlString|string {
                                        if (blank($state)) {
                                            return '';
                                        }

                                        $string = str($state);

                                        $charactersCount = $string->length();
                                        $wordsCount = $string->wordCount();

                                        return new HtmlString("$charactersCount characters <br /> $wordsCount words");
                                    }),
                            ]),
                        Grid::make(3)
                            ->schema([
                                DateTimePicker::make('created_at')
                                    ->default(now())
                                    ->disabled()
                                    ->required(),
                                DateTimePicker::make('updated_at')
                                    ->default(now())
                                    ->required(),
                                Select::make('authors')
                                    ->relationship('authors', 'name')
                                    ->default(auth()->user()->getKey())
                                    ->multiple()
                                    ->preload()
                                    ->required(),
                            ]),
                        SpatieMediaLibraryFileUpload::make('cover_image')
                            ->collection('cover_image')
                            ->image()
                            ->helperText(fn (): HtmlString => new HtmlString('The default of this image is set in the <a class="text-primary-600" target="_blank" href="' . Settings::getUrl() . '">settings</a>'))
                            ->columnSpanFull(),
                    ]),

                Section::make('Post content')
                    ->description('Here you can set the content of your post')
                    ->icon('heroicon-o-newspaper')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Repeater::make('blocks')
                            ->relationship('blocks')
                            ->hiddenLabel()
                            ->itemLabel(function (?array $state): string {
                                if (blank($state)) {
                                    return '';
                                }

                                $type = PostBlockType::findOrDefault($state['type'] ?? null);

                                if ($type->is(PostBlockType::UploadedImage)) {
                                    return $type->getLabel() . ': ' . $state['image_title'] ?? '';
                                }

                                if (! filled($state['content'] ?? null) || ! is_string($state['content'] ?? null)) {
                                    return '';
                                }

                                $content = str($state['content'] ?? '')
                                    ->stripTags()
                                    ->words(10, end: '')
                                    ->toString();

                                return $type->getLabel() . ': ' . $content;
                            })
                            ->collapsible()
                            ->columns()
                            ->reorderable()
                            ->orderColumn()
                            ->collapsed()
                            ->schema(fn (): array => [
                                Select::make('type')
                                    ->options(fn () => PostBlockType::asSelectOptions())
                                    ->default(PostBlockType::H2)
                                    ->required()
                                    ->reactive()
                                    ->selectablePlaceholder(false)
                                    ->columnSpanFull(),
                                RichEditor::make('content')
                                    ->live(onBlur: true)
                                    ->grow()
                                    ->helperText(function (?string $state): HtmlString|string {
                                        if (blank($state)) {
                                            return '';
                                        }

                                        $string = str($state);

                                        $charactersCount = $string->length();
                                        $wordsCount = $string->wordCount();

                                        return new HtmlString("$charactersCount characters <br /> $wordsCount words");
                                    })
                                    ->required()
                                    ->columnSpanFull()
                                    ->maxLength(
                                        fn (?string $state, Get $get): ?string => PostBlockType::findOrDefault($get('type'))->is(PostBlockType::Paragraph)
                                            ? 10_000
                                            : 256
                                    )
                                    ->dehydrateStateUsing(
                                        fn (?string $state, Get $get): ?string => PostBlockType::findOrDefault($get('type'))->is(PostBlockType::Paragraph)
                                            ? $state
                                            : strip_tags($state ?? ''),
                                    )
                                    ->hidden(fn (Get $get) => PostBlockType::findOrDefault($get('type'))->shouldHaveImageUpload()),
                                SpatieMediaLibraryFileUpload::make('image')
                                    ->collection('post_images')
                                    ->image()
                                    ->visible(fn (Get $get) => PostBlockType::findOrDefault($get('type'))->shouldHaveImageUpload())
                                    ->imageEditor()
                                    ->columnSpanFull(),
                                TextInput::make('image_title')
                                    ->visible(fn (Get $get) => PostBlockType::findOrDefault($get('type'))->shouldHaveImageSizeSettings()),
                                TextInput::make('image_alt')
                                    ->visible(fn (Get $get) => PostBlockType::findOrDefault($get('type'))->shouldHaveImageSizeSettings()),
                                TextInput::make('image_width')
                                    ->visible(fn (Get $get) => PostBlockType::findOrDefault($get('type'))->shouldHaveImageSizeSettings()),
                                TextInput::make('image_height')
                                    ->visible(fn (Get $get) => PostBlockType::findOrDefault($get('type'))->shouldHaveImageSizeSettings()),
                            ])
                            ->columnSpanFull(),
                        Grid::make()
                            ->schema(fn (Get $get) => [
                                RichEditor::make('reference_links')
                                    ->grow(),
                                Repeater::make('relatedPosts')
                                    ->relationship('relatedPosts')
                                    ->simple(
                                        Select::make('related_post_id')
                                            ->hiddenLabel()
                                            ->searchable()
                                            ->allowHtml()
                                            ->options(
                                                fn (Get $get) => Post::query()
                                                    ->where('site', PostDisplaySite::findOrDefault($get('../../site')))
                                                    ->limit(20)
                                                    ->get()
                                                    ->mapWithKeys(fn (Post $post) => [$post->getKey() => $post->asSelectOption()])
                                                    ->all(),
                                            )
                                            ->getSearchResultsUsing(
                                                fn (Get $get, string $search) => Post::query()
                                                    ->where('site', PostDisplaySite::findOrDefault($get('../../site')))
                                                    ->where('title', 'like', "%{$search}%")
                                                    ->limit(20)
                                                    ->get()
                                                    ->mapWithKeys(fn (Post $post) => [$post->getKey() => $post->asSelectOption()])
                                                    ->all(),
                                            )
                                            ->getOptionLabelUsing(fn (?string $state) => Post::query()->find($state)?->asSelectOption())
                                            ->required(),
                                    ),
                            ]),
                    ]),

                Section::make('Post meta')
                    ->description('Here you can set the meta data of your post')
                    ->icon('heroicon-o-cog')
                    ->columnSpanFull()
                    ->collapsible()
                    ->columns(1)
                    ->schema([
                        TextInput::make('slug')
                            ->required()
                            ->reactive()
                            ->unique('posts', 'slug', ignoreRecord: true)
                            ->helperText(
                                fn (Get $get, ?string $state): string => $state
                                    ? PostDisplaySite::findOrDefault($get('site'))->getWebsiteUrl() . $state
                                    : '',
                            ),
                        Select::make('categories')
                            ->relationship(titleAttribute: 'name')
                            ->multiple()
                            ->required()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(
                                        fn (?string $state, Set $set) => $set(
                                            'slug',
                                            str($state)->slug()->lower()->toString(),
                                        ),
                                    )
                                    ->required(),
                                TextInput::make('slug')
                                    ->required()
                                    ->unique('categories', 'slug'),
                            ])
                            ->createOptionAction(
                                fn (Action $action) => $action
                                    ->modalFooterActionsAlignment(Alignment::Center),
                            ),
                        Textarea::make('keywords')
                            ->helperText('Separate keywords with commas')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    /**
     * @throws Exception
     */
    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns(self::getTableColumns())
            ->filters([
                SelectFilter::make('site')
                    ->searchable()
                    ->options(PostDisplaySite::asSelectOptions()),
                SelectFilter::make('authors')
                    ->relationship('authors', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('tags')
                    ->relationship('tags', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('categories')
                    ->relationship('categories', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions(ActionGroup::make([
                ImportAction::make()
                    ->label('Import post blocks')
                    ->importer(PostBlockImporter::class)
                    ->options(fn (Post $record): array => [
                        'post_id' => $record->getKey(),
                    ])
                    ->modalFooterActionsAlignment(Alignment::Center)
                    ->before(fn (Post $record) => $record->blocks()->forceDelete()),
                EditAction::make(),
                DeleteAction::make(),
            ]))
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected static function getTableColumns(): array
    {
        return [
            TextColumn::make('site')
                ->badge()
                ->formatStateUsing(fn (?PostDisplaySite $state) => $state->getName())
                ->colors(PostDisplaySite::asColumnColors())
                ->toggleable(),
            TextColumn::make('categories.name')
                ->searchable()
                ->toggleable(),
            TextColumn::make('created_at')
                ->label('Published on')
                ->description(fn (?CarbonInterface $state) => $state?->format('H:i'))
                ->formatStateUsing(fn (?CarbonInterface $state) => $state?->format('d M Y')),
            TextColumn::make('authors.name')
                ->searchable()
                ->toggleable(),
            TextColumn::make('tags.name')
                ->searchable()
                ->toggleable(),
            TextColumn::make('title')
                ->searchable()
                ->toggleable(),
            TextColumn::make('slug')
                ->searchable()
                ->toggleable()
                ->toggledHiddenByDefault(),
            TextColumn::make('updated_at')
                ->label('Last updated')
                ->formatStateUsing(fn (?CarbonInterface $state) => $state?->diffForHumans()),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}
