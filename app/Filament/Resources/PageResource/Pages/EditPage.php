<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use App\Services\ContentService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('preview')
                ->label(__('admin.pages.actions.preview'))
                ->icon('heroicon-o-eye')
                ->color('info')
                ->url(fn () => url("/{$this->record->slug}?preview=draft"))
                ->openUrlInNewTab(),
            Actions\DeleteAction::make()
                ->after(function () {
                    app(ContentService::class)->invalidatePage($this->record->slug);
                }),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function afterSave(): void
    {
        app(ContentService::class)->invalidatePage($this->record->slug);
    }
}
