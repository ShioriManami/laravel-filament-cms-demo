<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SectionItemResource\Pages;
use App\Models\Section;
use App\Models\SectionItem;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SectionItemResource extends Resource
{
    protected static ?string $model = SectionItem::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.cms');
    }

    public static function getModelLabel(): string
    {
        return __('admin.section_items.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.section_items.plural');
    }

    private static function getSectionType(?string $sectionId): ?string
    {
        if (! $sectionId) {
            return null;
        }

        return Section::find($sectionId)?->type;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('section_id')
                    ->label(__('admin.section_items.fields.section'))
                    ->options(function () {
                        return Section::with('page')->get()->mapWithKeys(function ($section) {
                            $pageTitle = $section->page?->title ?? 'Sin Página';
                            $typeName = __("admin.sections.types.{$section->type}");

                            return [$section->id => "{$pageTitle} → {$typeName} ({$section->heading})"];
                        });
                    })
                    ->required()
                    ->searchable()
                    ->live(),

                // Dynamic content fields based on section type
                ...static::getContentFields(),

                TextInput::make('sort_order')
                    ->label(__('admin.section_items.fields.sort_order'))
                    ->numeric()
                    ->default(0),

                Toggle::make('is_visible')
                    ->label(__('admin.section_items.fields.is_visible'))
                    ->default(true),

                Select::make('status')
                    ->label(__('admin.section_items.fields.status'))
                    ->options([
                        'draft' => __('admin.common.draft'),
                        'published' => __('admin.common.published'),
                    ])
                    ->default('published')
                    ->required(),
            ]);
    }

    /**
     * Dynamic content fields that change based on the parent section's type.
     * Each fieldset is only visible when the selected section matches the expected type(s).
     *
     * @return array<\Filament\Schemas\Components\Component>
     */
    private static function getContentFields(): array
    {
        return [
            // === HERO CAROUSEL (slides + stats) ===
            Fieldset::make(__('admin.section_items.content_groups.hero'))
                ->schema([
                    Select::make('content.type')
                        ->label(__('admin.section_items.content_fields.item_type'))
                        ->options([
                            'slide' => __('admin.section_items.content_options.slide'),
                            'stat' => __('admin.section_items.content_options.stat'),
                        ])
                        ->required()
                        ->live(),
                    Select::make('content.image_source')
                        ->label(__('admin.section_items.content_fields.image_source'))
                        ->options([
                            'upload' => __('admin.section_items.content_options.upload_new'),
                            'existing' => __('admin.section_items.content_options.choose_existing'),
                        ])
                        ->default('upload')
                        ->live()
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'slide'),
                    FileUpload::make('content.image')
                        ->label(__('admin.section_items.content_fields.image_upload'))
                        ->directory('hero')
                        ->disk('public_assets')
                        ->image()
                        ->imageEditor()
                        ->visibility('public')
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'slide' && ($get('content.image_source') ?? 'upload') === 'upload'),
                    Select::make('content.image')
                        ->label(__('admin.section_items.content_fields.image_existing'))
                        ->options(function () {
                            $path = public_path('assets/hero');
                            if (!is_dir($path)) return [];
                            $files = array_filter(scandir($path), fn($f) => !in_array($f, ['.', '..']) && preg_match('/\.(png|jpg|jpeg|webp|gif|svg)$/i', $f));
                            $options = [];
                            foreach ($files as $file) {
                                $options["/assets/hero/{$file}"] = $file;
                            }
                            return $options;
                        })
                        ->searchable()
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'slide' && ($get('content.image_source') ?? '') === 'existing'),
                    TextInput::make('content.alt')
                        ->label(__('admin.section_items.content_fields.image_alt'))
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'slide'),
                    TextInput::make('content.value')
                        ->label(__('admin.section_items.content_fields.stat_value'))
                        ->helperText(__('admin.section_items.content_helpers.stat_value'))
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'stat'),
                    TextInput::make('content.label')
                        ->label(__('admin.section_items.content_fields.stat_label'))
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'stat'),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'hero_carousel')
                ->columnSpanFull(),

            // === STAT COUNTERS (standalone) ===
            Fieldset::make(__('admin.section_items.content_groups.stat'))
                ->schema([
                    TextInput::make('content.value')
                        ->label(__('admin.section_items.content_fields.stat_value'))
                        ->helperText(__('admin.section_items.content_helpers.stat_value'))
                        ->required(),
                    TextInput::make('content.label')
                        ->label(__('admin.section_items.content_fields.stat_label'))
                        ->required(),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'stat_counters')
                ->columnSpanFull(),

            // === SERVICE CARDS ===
            Fieldset::make(__('admin.section_items.content_groups.service'))
                ->schema([
                    TextInput::make('content.title')
                        ->label(__('admin.section_items.content_fields.title'))
                        ->required(),
                    Textarea::make('content.description')
                        ->label(__('admin.section_items.content_fields.description'))
                        ->rows(3)
                        ->required(),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'service_cards')
                ->columnSpanFull(),

            // === FEATURE CARDS ===
            Fieldset::make(__('admin.section_items.content_groups.feature'))
                ->schema([
                    Select::make('content.type')
                        ->label(__('admin.section_items.content_fields.item_type'))
                        ->options([
                            'feature' => __('admin.section_items.content_options.feature'),
                            'logo' => __('admin.section_items.content_options.logo'),
                        ])
                        ->required()
                        ->live(),
                    TextInput::make('content.title')
                        ->label(__('admin.section_items.content_fields.title'))
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'feature'),
                    Textarea::make('content.description')
                        ->label(__('admin.section_items.content_fields.description'))
                        ->rows(3)
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'feature'),
                    TextInput::make('content.name')
                        ->label(__('admin.section_items.content_fields.logo_name'))
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'logo'),
                    Select::make('content.logo_source')
                        ->label(__('admin.section_items.content_fields.image_source'))
                        ->options([
                            'upload' => __('admin.section_items.content_options.upload_new'),
                            'existing' => __('admin.section_items.content_options.choose_existing'),
                        ])
                        ->default('upload')
                        ->live()
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'logo'),
                    FileUpload::make('content.logo')
                        ->label(__('admin.section_items.content_fields.logo_upload'))
                        ->directory('marcas')
                        ->disk('public_assets')
                        ->image()
                        ->visibility('public')
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'logo' && ($get('content.logo_source') ?? 'upload') === 'upload'),
                    Select::make('content.logo')
                        ->label(__('admin.section_items.content_fields.logo_existing'))
                        ->options(function () {
                            $path = public_path('assets/marcas');
                            if (!is_dir($path)) return [];
                            $files = array_filter(scandir($path), fn($f) => !in_array($f, ['.', '..']) && preg_match('/\.(png|jpg|jpeg|webp|gif|svg)$/i', $f));
                            $options = [];
                            foreach ($files as $file) {
                                $options["/assets/marcas/{$file}"] = $file;
                            }
                            return $options;
                        })
                        ->searchable()
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'logo' && ($get('content.logo_source') ?? '') === 'existing'),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'feature_cards')
                ->columnSpanFull(),

            // === LOGO CAROUSEL ===
            Fieldset::make(__('admin.section_items.content_groups.logo'))
                ->schema([
                    TextInput::make('content.name')
                        ->label(__('admin.section_items.content_fields.logo_name'))
                        ->required(),
                    Select::make('content.logo_source')
                        ->label(__('admin.section_items.content_fields.image_source'))
                        ->options([
                            'upload' => __('admin.section_items.content_options.upload_new'),
                            'existing' => __('admin.section_items.content_options.choose_existing'),
                        ])
                        ->default('upload')
                        ->live(),
                    FileUpload::make('content.logo')
                        ->label(__('admin.section_items.content_fields.logo_upload'))
                        ->directory('marcas')
                        ->disk('public_assets')
                        ->image()
                        ->visibility('public')
                        ->visible(fn (Get $get) => ($get('content.logo_source') ?? 'upload') === 'upload'),
                    Select::make('content.logo')
                        ->label(__('admin.section_items.content_fields.logo_existing'))
                        ->options(function () {
                            $path = public_path('assets/marcas');
                            if (!is_dir($path)) return [];
                            $files = array_filter(scandir($path), fn($f) => !in_array($f, ['.', '..']) && preg_match('/\.(png|jpg|jpeg|webp|gif|svg)$/i', $f));
                            $options = [];
                            foreach ($files as $file) {
                                $options["/assets/marcas/{$file}"] = $file;
                            }
                            return $options;
                        })
                        ->searchable()
                        ->visible(fn (Get $get) => ($get('content.logo_source') ?? '') === 'existing'),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'logo_carousel')
                ->columnSpanFull(),

            // === MAP POINTS ===
            Fieldset::make(__('admin.section_items.content_groups.map'))
                ->schema([
                    TextInput::make('content.name')
                        ->label(__('admin.section_items.content_fields.state_name'))
                        ->required(),
                    TextInput::make('content.lat')
                        ->label(__('admin.section_items.content_fields.latitude'))
                        ->numeric()
                        ->required(),
                    TextInput::make('content.lng')
                        ->label(__('admin.section_items.content_fields.longitude'))
                        ->numeric()
                        ->required(),
                    TextInput::make('content.description')
                        ->label(__('admin.section_items.content_fields.office_description'))
                        ->helperText(__('admin.section_items.content_helpers.office_description')),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'map_points')
                ->columnSpanFull(),

            // === PERMITS ===
            Fieldset::make(__('admin.section_items.content_groups.permit'))
                ->schema([
                    Select::make('content.type')
                        ->label(__('admin.section_items.content_fields.item_type'))
                        ->options([
                            'permit' => __('admin.section_items.content_options.permit'),
                            'registration' => __('admin.section_items.content_options.registration'),
                            'iso' => __('admin.section_items.content_options.iso'),
                        ])
                        ->required(),
                    TextInput::make('content.title')
                        ->label(__('admin.section_items.content_fields.title'))
                        ->required(),
                    TextInput::make('content.description')
                        ->label(__('admin.section_items.content_fields.description')),
                    TextInput::make('content.permit_number')
                        ->label(__('admin.section_items.content_fields.permit_number')),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'permits')
                ->columnSpanFull(),

            // === TEXT BLOCKS (Misión / Visión / Valores) ===
            Fieldset::make(__('admin.section_items.content_groups.mission_vision'))
                ->schema([
                    Select::make('content.type')
                        ->label(__('admin.section_items.content_fields.item_type'))
                        ->options([
                            'mision' => __('admin.section_items.content_options.mision'),
                            'vision' => __('admin.section_items.content_options.vision'),
                            'valor' => __('admin.section_items.content_options.valor'),
                        ])
                        ->required()
                        ->live(),
                    Textarea::make('content.text')
                        ->label(__('admin.section_items.content_fields.text'))
                        ->rows(4)
                        ->visible(fn (Get $get) => in_array($get('content.type'), ['mision', 'vision'])),
                    TextInput::make('content.title')
                        ->label(__('admin.section_items.content_fields.value_name'))
                        ->visible(fn (Get $get) => ($get('content.type') ?? '') === 'valor'),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'text_blocks')
                ->columnSpanFull(),

            // === CTA ===
            Fieldset::make(__('admin.section_items.content_groups.cta'))
                ->schema([
                    TextInput::make('content.button_text')
                        ->label(__('admin.section_items.content_fields.button_text')),
                    TextInput::make('content.label')
                        ->label(__('admin.section_items.content_fields.button_label')),
                    TextInput::make('content.url')
                        ->label(__('admin.section_items.content_fields.button_url'))
                        ->helperText(__('admin.section_items.content_helpers.button_url')),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'cta')
                ->columnSpanFull(),

            // === TESTIMONIALS ===
            Fieldset::make(__('admin.section_items.content_groups.testimonial'))
                ->schema([
                    TextInput::make('content.name')
                        ->label(__('admin.section_items.content_fields.author_name'))
                        ->required(),
                    TextInput::make('content.role')
                        ->label(__('admin.section_items.content_fields.author_role')),
                    Textarea::make('content.text')
                        ->label(__('admin.section_items.content_fields.text'))
                        ->rows(3)
                        ->required(),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'testimonials')
                ->columnSpanFull(),

            // === FAQ ===
            Fieldset::make(__('admin.section_items.content_groups.faq'))
                ->schema([
                    TextInput::make('content.question')
                        ->label(__('admin.section_items.content_fields.question'))
                        ->required(),
                    Textarea::make('content.answer')
                        ->label(__('admin.section_items.content_fields.answer'))
                        ->rows(3)
                        ->required(),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'faq')
                ->columnSpanFull(),

            // === TIMELINE ===
            Fieldset::make(__('admin.section_items.content_groups.timeline'))
                ->schema([
                    TextInput::make('content.year')
                        ->label(__('admin.section_items.content_fields.year'))
                        ->required(),
                    TextInput::make('content.title')
                        ->label(__('admin.section_items.content_fields.title'))
                        ->required(),
                    Textarea::make('content.description')
                        ->label(__('admin.section_items.content_fields.description'))
                        ->rows(3),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'timeline')
                ->columnSpanFull(),

            // === TEAM ===
            Fieldset::make(__('admin.section_items.content_groups.team'))
                ->schema([
                    TextInput::make('content.name')
                        ->label(__('admin.section_items.content_fields.member_name'))
                        ->required(),
                    TextInput::make('content.role')
                        ->label(__('admin.section_items.content_fields.member_role'))
                        ->required(),
                    TextInput::make('content.photo')
                        ->label(__('admin.section_items.content_fields.member_photo'))
                        ->helperText(__('admin.section_items.content_helpers.member_photo')),
                    Textarea::make('content.bio')
                        ->label(__('admin.section_items.content_fields.member_bio'))
                        ->rows(3),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'team')
                ->columnSpanFull(),

            // === GALLERY ===
            Fieldset::make(__('admin.section_items.content_groups.gallery'))
                ->schema([
                    TextInput::make('content.title')
                        ->label(__('admin.section_items.content_fields.title')),
                    TextInput::make('content.image')
                        ->label(__('admin.section_items.content_fields.image_path'))
                        ->helperText(__('admin.section_items.content_helpers.image_path'))
                        ->required(),
                    TextInput::make('content.alt')
                        ->label(__('admin.section_items.content_fields.image_alt')),
                ])
                ->visible(fn (Get $get) => static::getSectionType($get('section_id')) === 'gallery')
                ->columnSpanFull(),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('section.page.title')
                    ->label(__('admin.section_items.table.page'))
                    ->sortable(),

                TextColumn::make('section.heading')
                    ->label(__('admin.section_items.fields.section'))
                    ->description(fn (SectionItem $record) => __("admin.sections.types.{$record->section?->type}"))
                    ->searchable(),

                TextColumn::make('content')
                    ->label(__('admin.section_items.table.identifier'))
                    ->formatStateUsing(function ($state) {
                        if (!is_array($state)) return '-';
                        return $state['title'] ?? $state['name'] ?? $state['value'] ?? $state['button_text'] ?? $state['text'] ?? $state['label'] ?? '-';
                    })
                    ->limit(35)
                    ->searchable(false),

                TextColumn::make('sort_order')
                    ->label(__('admin.section_items.fields.sort_order'))
                    ->sortable(),

                ToggleColumn::make('is_visible')
                    ->label(__('admin.section_items.fields.is_visible')),

                BadgeColumn::make('status')
                    ->label(__('admin.section_items.fields.status'))
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'published',
                    ]),
            ])
            ->defaultSort('sort_order')
            ->filters([
                SelectFilter::make('section_id')
                    ->label(__('admin.section_items.fields.section'))
                    ->options(function () {
                        return Section::with('page')->get()->mapWithKeys(function ($section) {
                            $pageTitle = $section->page?->title ?? '';

                            return [$section->id => "{$pageTitle} → {$section->heading}"];
                        });
                    })
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSectionItems::route('/'),
            'create' => Pages\CreateSectionItem::route('/create'),
            'edit' => Pages\EditSectionItem::route('/{record}/edit'),
        ];
    }
}
