<?php

namespace Tests\Feature;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\Section;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use DatabaseMigrations;

    public function test_the_application_returns_a_successful_response(): void
    {
        $page = Page::create(['slug' => 'home', 'title' => 'Home', 'status' => 'published']);
        Section::create(['page_id' => $page->id, 'type' => 'hero', 'slug' => 'hero', 'heading' => 'Test', 'sort_order' => 1, 'is_visible' => true, 'status' => 'published']);
        NavigationItem::create(['label' => 'Inicio', 'url' => '/', 'sort_order' => 1, 'is_active' => true]);
        foreach (['general', 'contact', 'social', 'footer'] as $group) {
            SiteSetting::create(['group' => $group, 'key' => 'placeholder', 'value' => 'test']);
        }

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
