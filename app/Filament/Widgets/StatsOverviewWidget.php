<?php

namespace App\Filament\Widgets;

use App\Models\ContactSubmission;
use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\Section;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(__('admin.dashboard.total_pages'), Page::count())
                ->description(__('admin.dashboard.pages_desc'))
                ->color('primary'),

            Stat::make(__('admin.dashboard.total_sections'), Section::count())
                ->description(__('admin.dashboard.sections_desc'))
                ->color('info'),

            Stat::make(__('admin.dashboard.new_submissions'), ContactSubmission::where('status', 'new')->count())
                ->description(__('admin.dashboard.submissions_desc'))
                ->color('danger'),

            Stat::make(__('admin.dashboard.navigation_items'), NavigationItem::count())
                ->description(__('admin.dashboard.navigation_desc'))
                ->color('success'),
        ];
    }
}
