<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\SiteSetting;
use App\Services\ContentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentServiceTest extends TestCase
{
    use RefreshDatabase;

    private ContentService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(ContentService::class);
    }

    public function test_get_page_returns_published_page_with_sections_and_items(): void
    {
        $page = Page::create([
            'slug' => 'home',
            'title' => 'Home',
            'status' => 'published',
        ]);

        $section = Section::create([
            'page_id' => $page->id,
            'type' => 'hero',
            'slug' => 'hero',
            'heading' => 'Welcome',
            'sort_order' => 1,
            'is_visible' => true,
            'status' => 'published',
        ]);

        SectionItem::create([
            'section_id' => $section->id,
            'content' => ['text' => 'Hello World'],
            'sort_order' => 1,
            'is_visible' => true,
            'status' => 'published',
        ]);

        $result = $this->service->getPage('home');

        $this->assertNotNull($result);
        $this->assertEquals('home', $result->slug);
        $this->assertCount(1, $result->sections);
        $this->assertCount(1, $result->sections->first()->items);
        $this->assertEquals('Hello World', $result->sections->first()->items->first()->content['text']);
    }

    public function test_get_page_returns_null_for_unpublished_page(): void
    {
        Page::create([
            'slug' => 'draft-page',
            'title' => 'Draft',
            'status' => 'draft',
        ]);

        $result = $this->service->getPage('draft-page');

        $this->assertNull($result);
    }

    public function test_get_page_with_preview_returns_draft_pages(): void
    {
        $page = Page::create([
            'slug' => 'draft-page',
            'title' => 'Draft',
            'status' => 'draft',
        ]);

        Section::create([
            'page_id' => $page->id,
            'type' => 'hero',
            'slug' => 'hidden-section',
            'heading' => 'Hidden',
            'sort_order' => 1,
            'is_visible' => false,
            'status' => 'draft',
        ]);

        $result = $this->service->getPage('draft-page', preview: true);

        $this->assertNotNull($result);
        $this->assertEquals('draft-page', $result->slug);
        $this->assertCount(1, $result->sections);
    }

    public function test_get_page_excludes_hidden_and_draft_sections_without_preview(): void
    {
        $page = Page::create([
            'slug' => 'home',
            'title' => 'Home',
            'status' => 'published',
        ]);

        Section::create([
            'page_id' => $page->id,
            'type' => 'hero',
            'slug' => 'visible',
            'heading' => 'Visible',
            'sort_order' => 1,
            'is_visible' => true,
            'status' => 'published',
        ]);

        Section::create([
            'page_id' => $page->id,
            'type' => 'text',
            'slug' => 'hidden',
            'heading' => 'Hidden',
            'sort_order' => 2,
            'is_visible' => false,
            'status' => 'published',
        ]);

        Section::create([
            'page_id' => $page->id,
            'type' => 'text',
            'slug' => 'draft',
            'heading' => 'Draft',
            'sort_order' => 3,
            'is_visible' => true,
            'status' => 'draft',
        ]);

        $result = $this->service->getPage('home');

        $this->assertCount(1, $result->sections);
        $this->assertEquals('visible', $result->sections->first()->slug);
    }

    public function test_get_settings_returns_key_value_array_for_group(): void
    {
        SiteSetting::create(['group' => 'general', 'key' => 'site_name', 'value' => 'Lumen Agency']);
        SiteSetting::create(['group' => 'general', 'key' => 'tagline', 'value' => 'Tu mejor opción']);
        SiteSetting::create(['group' => 'contact', 'key' => 'email', 'value' => 'info@test.com']);

        $result = $this->service->getSettings('general');

        $this->assertIsArray($result);
        $this->assertArrayHasKey('site_name', $result);
        $this->assertArrayHasKey('tagline', $result);
        $this->assertArrayNotHasKey('email', $result);
        $this->assertEquals('Lumen Agency', $result['site_name']);
    }

    public function test_get_settings_returns_empty_array_for_nonexistent_group(): void
    {
        $result = $this->service->getSettings('nonexistent');

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function test_get_navigation_returns_only_active_items_ordered_by_sort_order(): void
    {
        NavigationItem::create([
            'label' => 'Servicios',
            'url' => '/servicios',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        NavigationItem::create([
            'label' => 'Inicio',
            'url' => '/',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        NavigationItem::create([
            'label' => 'Oculto',
            'url' => '/oculto',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $result = $this->service->getNavigation();

        $this->assertCount(2, $result);
        $this->assertEquals('Inicio', $result->first()->label);
        $this->assertEquals('Servicios', $result->last()->label);
    }
}
