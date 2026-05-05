<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.settings');
    }

    public static function getModelLabel(): string
    {
        return __('admin.site_settings.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.site_settings.plural');
    }

    protected static function getKeyDescriptions(): array
    {
        return [
            'brand_name' => __('admin.site_settings.key_descriptions.brand_name'),
            'email' => __('admin.site_settings.key_descriptions.email'),
            'phone' => __('admin.site_settings.key_descriptions.phone'),
            'address' => __('admin.site_settings.key_descriptions.address'),
            'whatsapp' => __('admin.site_settings.key_descriptions.whatsapp'),
            'schedule' => __('admin.site_settings.key_descriptions.schedule'),
            'facebook' => __('admin.site_settings.key_descriptions.facebook'),
            'instagram' => __('admin.site_settings.key_descriptions.instagram'),
            'linkedin' => __('admin.site_settings.key_descriptions.linkedin'),
            'footer_description' => __('admin.site_settings.key_descriptions.footer_description'),
            'copyright' => __('admin.site_settings.key_descriptions.copyright'),
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('group')
                    ->label(__('admin.site_settings.fields.group'))
                    ->options([
                        'general' => __('admin.site_settings.groups.general'),
                        'contact' => __('admin.site_settings.groups.contact'),
                        'social' => __('admin.site_settings.groups.social'),
                        'footer' => __('admin.site_settings.groups.footer'),
                    ])
                    ->required()
                    ->live(),

                TextInput::make('key')
                    ->label(fn (Get $get) => ($get('group') === 'social')
                        ? __('admin.site_settings.social_fields.platform')
                        : __('admin.site_settings.fields.key'))
                    ->required()
                    ->maxLength(255)
                    ->helperText(fn (Get $get) => ($get('group') === 'social')
                        ? __('admin.site_settings.social_fields.platform_helper')
                        : __('admin.site_settings.helpers.key')),

                Textarea::make('value')
                    ->label(fn (Get $get) => ($get('group') === 'social')
                        ? __('admin.site_settings.social_fields.url')
                        : __('admin.site_settings.fields.value'))
                    ->rows(2)
                    ->helperText(fn (Get $get) => ($get('group') === 'social')
                        ? __('admin.site_settings.social_fields.url_helper')
                        : __('admin.site_settings.fields.value_helper')),

                FileUpload::make('icon')
                    ->label(__('admin.site_settings.social_fields.icon'))
                    ->helperText(__('admin.site_settings.social_fields.icon_helper'))
                    ->directory('icons/social')
                    ->disk('public_assets')
                    ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/webp'])
                    ->visibility('public')
                    ->visible(fn (Get $get) => $get('group') === 'social'),

                Hidden::make('type')
                    ->default('text'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                BadgeColumn::make('group')
                    ->label(__('admin.site_settings.fields.group'))
                    ->formatStateUsing(fn (string $state): string => __("admin.site_settings.groups.{$state}"))
                    ->colors([
                        'primary' => 'general',
                        'success' => 'contact',
                        'info' => 'social',
                        'warning' => 'footer',
                    ])
                    ->searchable()
                    ->sortable(),

                TextColumn::make('key')
                    ->label(__('admin.site_settings.fields.key'))
                    ->formatStateUsing(fn (string $state): string => ucfirst(str_replace('_', ' ', $state)))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->label(__('admin.site_settings.fields.description'))
                    ->state(function (SiteSetting $record): string {
                        $descriptions = static::getKeyDescriptions();
                        return $descriptions[$record->key] ?? '';
                    }),

                TextColumn::make('value')
                    ->label(__('admin.site_settings.fields.value'))
                    ->limit(50),

                TextColumn::make('updated_at')
                    ->label(__('admin.site_settings.fields.updated_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('group')
                    ->label(__('admin.site_settings.fields.group'))
                    ->options([
                        'general' => __('admin.site_settings.groups.general'),
                        'contact' => __('admin.site_settings.groups.contact'),
                        'social' => __('admin.site_settings.groups.social'),
                        'footer' => __('admin.site_settings.groups.footer'),
                    ]),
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
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}
