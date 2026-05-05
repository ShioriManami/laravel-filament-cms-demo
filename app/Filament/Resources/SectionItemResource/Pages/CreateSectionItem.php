<?php

namespace App\Filament\Resources\SectionItemResource\Pages;

use App\Filament\Resources\SectionItemResource;
use App\Services\ContentService;
use Filament\Resources\Pages\CreateRecord;

class CreateSectionItem extends CreateRecord
{
    protected static string $resource = SectionItemResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        app(ContentService::class)->invalidatePage($this->record->section->page->slug);
    }
}
