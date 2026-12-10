<?php
namespace App\Filament\Resources\Poetries;
use App\Models\PoetBook;
use App\Models\Poetry;
use App\Enums\PoetryLayoutType;


use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Utilities\Get;

use Filament\Forms\Components\FileUpload;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

use Filament\Resources\Resource;
use App\Filament\Resources\Poetries\Pages;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Section;


class PoetryResource extends Resource
{
    protected static ?string $model = Poetry::class;
	public static function canViewAny(): bool
	{
		return auth()->user()?->can('edit all poetry') ?? false;
	}

	public static function canView(\Illuminate\Database\Eloquent\Model $record): bool
	{
		return auth()->user()?->can('edit all poetry') ?? false;
	}

	public static function canCreate(): bool
	{
		$user = auth()->user();

		return $user !== null
			&& $user->can('edit all poetry')
			&& $user->can('create poetry');
	}

	public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
	{
		return auth()->user()?->can('edit all poetry') ?? false;
	}

	public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
	{
		return auth()->user()?->hasAnyRole([
			'Super Admin',
			'Administrator',
		]) ?? false;
	}

	public static function canDeleteAny(): bool
	{
		return auth()->user()?->hasAnyRole([
			'Super Admin',
			'Administrator',
		]) ?? false;
	}

    protected static string|\UnitEnum|null
        $navigationGroup = 'Poetry Management';

    protected static string|\BackedEnum|null
        $navigationIcon = 'heroicon-o-book-open';

    protected static bool
        $shouldRegisterNavigation = true;

    /**
     * FORM
     */
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                Tabs::make('PoetryTabs')

                    ->tabs([

                        /**
                         * BASIC
                         */
                        Tabs\Tab::make('Basic')

                            ->schema([

                                Section::make()

                                    ->schema([

                                        Grid::make(2)

                                            ->schema([

                                                Select::make('poet_id')
                                                    ->label('شاعر')
                                                    ->relationship(
                                                        'poet',
                                                        'name_urdu'
                                                    )
                                                    ->searchable()
                                                    ->preload()
                                                    ->required(),

                                                Select::make('poet_book_id')
                                                    ->label('شعری مجموعہ / کتاب')
                                                    ->relationship(
                                                        'book',
                                                        'title_urdu'
                                                    )
                                                    ->searchable()
                                                    ->preload()
                                                    ->helperText('اختیاری: اس کلام کو کسی موجودہ کتاب سے منسلک کریں۔'),

                                                Select::make(
                                                    'poetry_category_id'
                                                )
                                                    ->relationship(
                                                        'category',
                                                        'title_english'
                                                    )
                                                    ->searchable()
                                                    ->preload()
                                                    ->required(),

                                            ]),

                                        Grid::make(2)

                                            ->schema([

                                                TextInput::make('title_urdu')
                                                    ->required()
                                                    ->live(debounce: 500),

                                                TextInput::make(
                                                    'title_english'
                                                ),

                                            ]),

                                        TextInput::make('poem_sub_title')
                                            ->label('ذیلی عنوان')
                                            ->maxLength(255),

                                        TextInput::make('slug')
                                            ->required()
                                            ->unique(
                                                ignoreRecord: true
                                            ),

                                        Select::make('type')
                                            ->options([
                                                'ghazal' => 'Ghazal',
                                                'nazam' => 'Nazam',
                                                'sher' => 'Sher',
                                                'rubai' => 'Rubai',
                                            ])
                                            ->required(),

                                    ])

                            ]),

                        /**
                         * CONTENT
                         */
                        Tabs\Tab::make('Content')

                            ->schema([

                                Textarea::make(
                                    'content_urdu'
                                )
                                    ->rows(12),

                                Textarea::make(
                                    'content_english'
                                )
                                    ->rows(8),

                                Textarea::make(
                                    'roman_urdu'
                                )
                                    ->rows(8),

                            ]),

                        /**
						/**
                        * VERSES
                        */
                        Tabs\Tab::make('Verses')
                            ->schema([
                                Repeater::make('ungroupedVerses')
                                    ->relationship()
                                    ->schema([
                                        Textarea::make('misra_1')
                                            ->required()
                                            ->live(debounce: 500),

                                        Textarea::make('misra_2')
                                            ->live(debounce: 500),

                                        TextInput::make('sort_order')
                                            ->numeric()
                                            ->default(0),
                                    ])
                                    ->collapsed()
                                    ->cloneable()
                                    ->reorderable()
                                    ->defaultItems(1),
                            ]),
						/**
                        * LAYOUT STUDIO
                        */
                        Tabs\Tab::make('Layout Studio')
                            ->schema([
                                Section::make('Public presentation')
                                    ->description('Choose how this poem should be arranged on the public PoetryPortal. Automatic follows the poem genre.')
                                    ->schema([
                                        Select::make('layout_type')
                                            ->label('Poetry layout')
                                            ->options(PoetryLayoutType::options())
                                            ->default('auto')
                                            ->required()
                                            ->live(),
                                        Textarea::make('layout_editor_notes')
                                            ->label('Editorial layout notes')
                                            ->helperText('Optional instructions for the editor. These notes do not appear on the public poem.')
                                            ->rows(3)
                                            ->dehydrated(false),
                                        ViewField::make('layout_preview')
                                            ->label('Live layout preview')
                                            ->view('filament.forms.components.poetry-layout-preview')
                                            ->viewData(fn (Get $get): array => [
												'poemTitle' => $get('title_urdu'),
												'poemType' => $get('type'),
												'bookLayoutType' => $get('poet_book_id')
												? (PoetBook::query()
													->whereKey($get('poet_book_id'))
													->value('default_layout_type') ?? 'auto')
												: 'auto',
												'legacyVerses' => $get('ungroupedVerses') ?? [],
												'stanzas' => $get('stanzas') ?? [],
											])
                                            ->dehydrated(false),
                            ]),
                            ]),

                        /**
                         * STANZA / BAND STRUCTURE
                         */
                        Tabs\Tab::make('Stanzas & Bands')
                            ->schema([
                                Repeater::make('stanzas')
                                    ->relationship()
                                    ->label('Stanza / Band blocks')
                                    ->helperText('ہر بند الگ بنائیں۔ ہر بند کے اندر مصرعے یا اشعار ترتیب سے درج کریں۔ پرانے غیر منقسم اشعار محفوظ رہیں گے۔')
                                    ->schema([
                                        TextInput::make('stanza_heading')
                                            ->label('Band heading')
                                            ->maxLength(255)
                                            ->live(debounce: 500),
                                        Repeater::make('verses')
                                            ->relationship()
                                            ->label('Lines / couplets in this band')
                                            ->schema([
                                                Textarea::make('misra_1')->label('Misra 1')->required()->rows(2)->live(debounce: 500),
                                                Textarea::make('misra_2')->label('Misra 2')->rows(2)->live(debounce: 500),
                                                TextInput::make('sort_order')->numeric()->default(0),
                                            ])
                                            ->defaultItems(1)
                                            ->reorderable()
                                            ->collapsed(),
                                    ])
                                    ->defaultItems(0)
                                    ->reorderable()
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => $state['stanza_heading'] ?? null)
                                    ->helperText('Create a separate block for each Band. Lines are kept in their own verse records and retain their order.'),
                                Placeholder::make('layout_editor_safety')
                                    ->label('Existing poetry protection')
                                    ->content('This editor adds or updates stanza and verse relationships. Existing poetry is not automatically regrouped or rewritten.'),
                            ]),

                        /**
                         * MEDIA
                         */
                        Tabs\Tab::make('Media')

                            ->schema([

                                FileUpload::make('featured_image')
									->image()
									->directory('poetry/images'),

								FileUpload::make('audio')
									->directory('poetry/audio'),

                            ]),

                        /**
                         * SEO
                         */
                        Tabs\Tab::make('SEO')

                            ->schema([

                                TextInput::make(
                                    'meta_title'
                                ),

                                Textarea::make(
                                    'meta_description'
                                ),

                            ]),

                        /**
                         * SETTINGS
                         */
                        Tabs\Tab::make('Settings')

                            ->schema([

                                Select::make('status')

                                    ->options([
                                        'draft' => 'Draft',
                                        'published' => 'Published',
                                        'archived' => 'Archived',
                                    ])

                                    ->default('draft')

                                    ->required(),

                                Toggle::make(
                                    'is_featured'
                                ),

                            ]),

                    ])

            ]);
    }

    /**
     * TABLE
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('title_urdu')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('poet.name_english')
                    ->sortable(),

                TextColumn::make('type'),

                TextColumn::make('status'),

                IconColumn::make('is_featured')
                    ->boolean(),

                TextColumn::make('views')
                    ->sortable(),

            ]);
    }

    /**
     * PAGES
     */
    public static function getPages(): array
    {
        return [

            'index' =>
                Pages\ListPoetries::route('/'),

            'create' =>
                Pages\CreatePoetry::route('/create'),

            'edit' =>
                Pages\EditPoetry::route('/{record}/edit'),

        ];
    }
}