<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NavigationItemResource\Pages;
use App\Models\NavigationItem;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class NavigationItemResource extends Resource
{
    protected static ?string $model = NavigationItem::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-bars-3';

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.settings');
    }

    public static function getModelLabel(): string
    {
        return __('admin.navigation_items.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.navigation_items.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')
                    ->label(__('admin.navigation_items.fields.label'))
                    ->required()
                    ->maxLength(255),

                TextInput::make('url')
                    ->label(__('admin.navigation_items.fields.url'))
                    ->required()
                    ->maxLength(255),

                Select::make('target')
                    ->label(__('admin.navigation_items.fields.target'))
                    ->options([
                        '_self' => __('admin.navigation_items.targets._self'),
                        '_blank' => __('admin.navigation_items.targets._blank'),
                    ])
                    ->default('_self'),

                TextInput::make('sort_order')
                    ->label(__('admin.navigation_items.fields.sort_order'))
                    ->numeric()
                    ->default(0),

                Toggle::make('is_active')
                    ->label(__('admin.navigation_items.fields.is_active'))
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')
                    ->label(__('admin.navigation_items.fields.label'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('url')
                    ->label(__('admin.navigation_items.fields.url'))
                    ->searchable(),

                TextColumn::make('target')
                    ->label(__('admin.navigation_items.fields.target'))
                    ->sortable(),

                TextColumn::make('sort_order')
                    ->label(__('admin.navigation_items.fields.sort_order'))
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label(__('admin.navigation_items.fields.is_active')),
            ])
            ->defaultSort('sort_order', 'asc')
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
            'index' => Pages\ListNavigationItems::route('/'),
            'create' => Pages\CreateNavigationItem::route('/create'),
            'edit' => Pages\EditNavigationItem::route('/{record}/edit'),
        ];
    }
}
