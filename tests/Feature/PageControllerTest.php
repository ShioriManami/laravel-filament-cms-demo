<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\Section;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class PageControllerTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        putenv('CMS_ENABLED=true');
        $this->refreshApplication();
    }

    protected function tearDown(): void
    {
        putenv('CMS_ENABLED');
        parent::tearDown();
    }

    private function seedFullPage(string $slug = 'home', string $status = 'published'): Page
    {
        $page = Page::create([
            'slug' => $slug,
            'title' => ucfirst($slug),
            'status' => $status,
        ]);

        Section::create([
            'page_id' => $page->id,
            'type' => 'hero',
            'slug' => 'hero',
            'heading' => 'Welcome',
            'sort_order' => 1,
            'is_visible' => true,
            'status' => $status,
        ]);

        NavigationItem::create([
            'label' => 'Inicio',
            'url' => '/',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        foreach (['general', 'contact', 'social', 'footer'] as $group) {
            SiteSetting::create([
                'group' => $group,
                'key' => 'placeholder',
                'value' => 'test',
            ]);
        }

        return $page;
    }

    public function test_home_page_returns_200_with_cms_data(): void
    {
        $this->seedFullPage('home');

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewHas('page');
        $response->assertViewHas('sections');
        $response->assertViewHas('settings');
        $response->assertViewHas('navigation');
    }

    public function test_404_for_nonexistent_page_slug(): void
    {
        $response = $this->get('/nosotros');

        $response->assertStatus(404);
    }

    public function test_preview_mode_returns_403_for_unauthenticated_users(): void
    {
        $this->seedFullPage('home', 'draft');

        $response = $this->get('/?preview=draft');

        $response->assertStatus(403);
    }

    public function test_preview_mode_returns_403_for_non_admin_users(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->seedFullPage('home', 'draft');

        $response = $this->actingAs($user)->get('/?preview=draft');

        $response->assertStatus(403);
    }

    public function test_preview_mode_returns_200_for_admin_users(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->seedFullPage('home', 'draft');

        $response = $this->actingAs($admin)->get('/?preview=draft');

        $response->assertStatus(200);
        $response->assertViewHas('page');
        $response->assertViewHas('sections');
    }
}
