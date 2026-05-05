<?php

namespace App\Services;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\Section;
use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Collection;

class ContentService
{
    public function getPage(string $slug, bool $preview = false): ?Page
    {
        return $this->buildPageQuery($slug, $preview)->first();
    }

    public function getSection(string $pageSlug, string $sectionSlug): ?Section
    {
        $page = Page::query()
            ->published()
            ->where('slug', $pageSlug)
            ->first();

        if (! $page) {
            return null;
        }

        return Section::query()
            ->where('page_id', $page->id)
            ->where('slug', $sectionSlug)
            ->visible()
            ->published()
            ->with(['items' => fn ($q) => $q->visible()->published()->orderBy('sort_order')])
            ->first();
    }

    public function getSettings(string $group): array
    {
        return SiteSetting::getGroup($group);
    }

    public function getNavigation(): Collection
    {
        return NavigationItem::active()->get();
    }

    public function invalidatePage(string $slug): void
    {
        // No-op: caching removed — kept for interface compatibility with Filament hooks
    }

    public function invalidateSettings(string $group): void
    {
        // No-op
    }

    public function invalidateNavigation(): void
    {
        // No-op
    }

    public function invalidateAll(): void
    {
        // No-op
    }

    private function buildPageQuery(string $slug, bool $preview = false): \Illuminate\Database\Eloquent\Builder
    {
        $query = Page::query()->where('slug', $slug);

        if (! $preview) {
            $query->published();
        }

        return $query->with([
            'sections' => function ($q) use ($preview) {
                if (! $preview) {
                    $q->visible()->published();
                }
                $q->orderBy('sort_order');

                $q->with(['items' => function ($itemQuery) use ($preview) {
                    if (! $preview) {
                        $itemQuery->visible()->published();
                    }
                    $itemQuery->orderBy('sort_order');
                }]);
            },
        ]);
    }
}
