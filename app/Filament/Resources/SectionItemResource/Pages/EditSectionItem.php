<?php

namespace App\Filament\Resources\SectionItemResource\Pages;

use App\Filament\Resources\SectionItemResource;
use App\Services\ContentService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSectionItem extends EditRecord
{
    protected static string $resource = SectionItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->after(function () {
                    app(ContentService::class)->invalidatePage($this->record->section->page->slug);
                }),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function afterSave(): void
    {
        app(ContentService::class)->invalidatePage($this->record->section->page->slug);
    }
}
