<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Tutorial extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?int $navigationSort = 99;

    protected string $view = 'filament.pages.tutorial';

    public static function getNavigationGroup(): ?string
    {
        return __('admin.tutorial.nav_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.tutorial.nav_label');
    }

    public function getTitle(): string
    {
        return __('admin.tutorial.title');
    }
}
