<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SectionResource\Pages;
use App\Models\Section;
use Filament\Schemas\Components\Fieldset;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class SectionResource extends Resource
{
    protected static ?string $model = Section::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-group';

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.cms');
    }

    public static function getModelLabel(): string
    {
        return __('admin.sections.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.sections.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('page_id')
                    ->label(__('admin.sections.fields.page'))
                    ->relationship('page', 'title')
                    ->required()
                    ->searchable()
                    ->preload(),

                Select::make('type')
                    ->label(__('admin.sections.fields.type'))
                    ->options([
                        'hero_carousel' => __('admin.sections.types.hero_carousel'),
                        'hero_simple' => __('admin.sections.types.hero_simple'),
                        'service_cards' => __('admin.sections.types.service_cards'),
                        'feature_cards' => __('admin.sections.types.feature_cards'),
                        'stat_counters' => __('admin.sections.types.stat_counters'),
                        'permit_federal' => __('admin.sections.types.permit_federal'),
                        'registros_oficiales' => __('admin.sections.types.registros_oficiales'),
                        'iso_certifications' => __('admin.sections.types.iso_certifications'),
                        'client_logos' => __('admin.sections.types.client_logos'),
                        'map_points' => __('admin.sections.types.map_points'),
                        'zone_cards' => __('admin.sections.types.zone_cards'),
                        'cta' => __('admin.sections.types.cta'),
                        'contact_info' => __('admin.sections.types.contact_info'),
                        'contact_form' => __('admin.sections.types.contact_form'),
                        'mision_vision_valores' => __('admin.sections.types.mision_vision_valores'),
                        'service_grid' => __('admin.sections.types.service_grid'),
                        'por_que_elegirnos' => __('admin.sections.types.por_que_elegirnos'),
                    ])
                    ->required()
                    ->searchable()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),

                TextInput::make('slug')
                    ->label(__('admin.sections.fields.slug'))
                    ->maxLength(255)
                    ->disabled()
                    ->dehydrated()
                    ->helperText(__('admin.sections.helpers.slug')),

                Fieldset::make(__('admin.sections.fields.heading'))
                    ->schema([
                        TextInput::make('heading')
                            ->label(__('admin.sections.fields.heading'))
                            ->maxLength(255),

                        Textarea::make('subheading')
                            ->label(__('admin.sections.fields.subheading'))
                            ->maxLength(500)
                            ->rows(3),
                    ]),

                TextInput::make('sort_order')
                    ->label(__('admin.sections.fields.sort_order'))
                    ->numeric()
                    ->default(0)
                    ->helperText(__('admin.sections.helpers.sort_order')),

                Toggle::make('is_visible')
                    ->label(__('admin.sections.fields.is_visible'))
                    ->default(true),

                Select::make('status')
                    ->label(__('admin.sections.fields.status'))
                    ->options([
                        'draft' => __('admin.sections.statuses.draft'),
                        'published' => __('admin.sections.statuses.published'),
                    ])
                    ->default('published')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('page.title')
                    ->label(__('admin.sections.fields.page'))
                    ->searchable()
                    ->sortable(),

                BadgeColumn::make('type')
                    ->label(__('admin.sections.fields.type'))
                    ->formatStateUsing(fn (string $state): string => __("admin.sections.types.{$state}"))
                    ->searchable(),

                TextColumn::make('heading')
                    ->label(__('admin.sections.fields.heading'))
                    ->searchable()
                    ->limit(30),

                TextColumn::make('items_count')
                    ->label(__('admin.sections.table.items_count'))
                    ->counts('items')
                    ->sortable(),

                TextColumn::make('sort_order')
                    ->label(__('admin.sections.fields.sort_order'))
                    ->sortable(),

                ToggleColumn::make('is_visible')
                    ->label(__('admin.sections.fields.is_visible')),

                BadgeColumn::make('status')
                    ->label(__('admin.sections.fields.status'))
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'published',
                    ]),
            ])
            ->defaultSort('sort_order')
            ->filters([
                SelectFilter::make('page_id')
                    ->relationship('page', 'title')
                    ->label(__('admin.sections.fields.page'))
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
            'index' => Pages\ListSections::route('/'),
            'create' => Pages\CreateSection::route('/create'),
            'edit' => Pages\EditSection::route('/{record}/edit'),
        ];
    }
}
