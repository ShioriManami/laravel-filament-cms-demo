<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use Filament\Widgets\Widget;

class PreviewLinksWidget extends Widget
{
    protected string $view = 'filament.widgets.preview-links';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 2;
}
