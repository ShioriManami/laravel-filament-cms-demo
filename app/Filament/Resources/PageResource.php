<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Schemas\Components\Section as FormSection;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.cms');
    }

    public static function getModelLabel(): string
    {
        return __('admin.pages.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.pages.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label(__('admin.pages.fields.title'))
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),

                TextInput::make('slug')
                    ->label(__('admin.pages.fields.slug'))
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->disabled()
                    ->dehydrated()
                    ->helperText(__('admin.pages.helpers.slug')),

                FormSection::make(__('admin.pages.seo_section'))
                    ->schema([
                        TextInput::make('meta_title')
                            ->label(__('admin.pages.fields.meta_title'))
                            ->maxLength(255),

                        Textarea::make('meta_description')
                            ->label(__('admin.pages.fields.meta_description'))
                            ->maxLength(500)
                            ->rows(3),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Select::make('status')
                    ->label(__('admin.pages.fields.status'))
                    ->options([
                        'draft' => __('admin.pages.statuses.draft'),
                        'published' => __('admin.pages.statuses.published'),
                    ])
                    ->default('published')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label(__('admin.pages.fields.title'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->label(__('admin.pages.fields.slug'))
                    ->searchable(),

                BadgeColumn::make('status')
                    ->label(__('admin.pages.fields.status'))
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'published',
                    ]),

                TextColumn::make('updated_at')
                    ->label(__('admin.pages.fields.updated_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->actions([
                Action::make('preview')
                    ->label(__('admin.pages.actions.preview'))
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->url(fn (Page $record) => url("/{$record->slug}?preview=draft"))
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
