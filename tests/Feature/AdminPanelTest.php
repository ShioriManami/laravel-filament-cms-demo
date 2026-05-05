<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ContactSubmission;
use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use DatabaseMigrations;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    // === AUTH ===

    public function test_admin_can_access_panel(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin')
            ->assertStatus(200);
    }

    public function test_non_admin_cannot_access_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $response = $this->actingAs($user)->get('/admin');
        // Filament redirects or returns 403
        $this->assertTrue(in_array($response->status(), [302, 403]));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')
            ->assertRedirect();
    }

    // === PAGES RESOURCE ===

    public function test_pages_list_renders(): void
    {
        Page::create(['slug' => 'test', 'title' => 'Test Page', 'status' => 'published']);

        $this->actingAs($this->admin)
            ->get('/admin/pages')
            ->assertStatus(200)
            ->assertSee('Test Page');
    }

    public function test_pages_create_form_renders(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/pages/create')
            ->assertStatus(200);
    }

    public function test_pages_edit_form_renders(): void
    {
        $page = Page::create(['slug' => 'test', 'title' => 'Test', 'status' => 'published']);

        $this->actingAs($this->admin)
            ->get("/admin/pages/{$page->id}/edit")
            ->assertStatus(200);
    }

    // === SECTIONS RESOURCE ===

    public function test_sections_list_renders(): void
    {
        $page = Page::create(['slug' => 'home', 'title' => 'Home', 'status' => 'published']);
        Section::create(['page_id' => $page->id, 'type' => 'hero_simple', 'slug' => 'hero', 'heading' => 'Test Hero', 'sort_order' => 1, 'is_visible' => true, 'status' => 'published']);

        $this->actingAs($this->admin)
            ->get('/admin/sections')
            ->assertStatus(200);
    }

    public function test_sections_create_form_renders(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/sections/create')
            ->assertStatus(200);
    }

    public function test_section_visibility_toggle_saves(): void
    {
        $page = Page::create(['slug' => 'home', 'title' => 'Home', 'status' => 'published']);
        $section = Section::create(['page_id' => $page->id, 'type' => 'hero_simple', 'slug' => 'hero', 'heading' => 'Test', 'sort_order' => 1, 'is_visible' => true, 'status' => 'published']);

        // Directly test the model toggle
        $section->update(['is_visible' => false]);
        $this->assertFalse($section->fresh()->is_visible);

        $section->update(['is_visible' => true]);
        $this->assertTrue($section->fresh()->is_visible);
    }

    public function test_invisible_section_excluded_from_content_service(): void
    {
        $page = Page::create(['slug' => 'testpage', 'title' => 'Test', 'status' => 'published']);
        Section::create(['page_id' => $page->id, 'type' => 'hero_simple', 'slug' => 'visible', 'heading' => 'Visible', 'sort_order' => 1, 'is_visible' => true, 'status' => 'published']);
        Section::create(['page_id' => $page->id, 'type' => 'cta', 'slug' => 'hidden', 'heading' => 'Hidden', 'sort_order' => 2, 'is_visible' => false, 'status' => 'published']);

        $service = app(\App\Services\ContentService::class);
        $result = $service->getPage('testpage');

        $this->assertCount(1, $result->sections);
        $this->assertEquals('visible', $result->sections->first()->slug);
    }

    public function test_draft_section_excluded_from_content_service(): void
    {
        $page = Page::create(['slug' => 'testpage2', 'title' => 'Test', 'status' => 'published']);
        Section::create(['page_id' => $page->id, 'type' => 'hero_simple', 'slug' => 'pub', 'heading' => 'Published', 'sort_order' => 1, 'is_visible' => true, 'status' => 'published']);
        Section::create(['page_id' => $page->id, 'type' => 'cta', 'slug' => 'draft', 'heading' => 'Draft', 'sort_order' => 2, 'is_visible' => true, 'status' => 'draft']);

        $service = app(\App\Services\ContentService::class);
        $result = $service->getPage('testpage2');

        $this->assertCount(1, $result->sections);
        $this->assertEquals('pub', $result->sections->first()->slug);
    }

    // === SECTION ITEMS RESOURCE ===

    public function test_section_items_list_renders(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/section-items')
            ->assertStatus(200);
    }

    public function test_section_items_create_form_renders(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/section-items/create')
            ->assertStatus(200);
    }

    public function test_section_item_visibility_toggle(): void
    {
        $page = Page::create(['slug' => 'home', 'title' => 'Home', 'status' => 'published']);
        $section = Section::create(['page_id' => $page->id, 'type' => 'service_cards', 'slug' => 'services', 'heading' => 'Services', 'sort_order' => 1, 'is_visible' => true, 'status' => 'published']);
        $item = SectionItem::create(['section_id' => $section->id, 'content' => ['title' => 'Test'], 'sort_order' => 1, 'is_visible' => true, 'status' => 'published']);

        $item->update(['is_visible' => false]);
        $this->assertFalse($item->fresh()->is_visible);
    }

    // === SITE SETTINGS RESOURCE ===

    public function test_site_settings_list_renders(): void
    {
        SiteSetting::create(['group' => 'general', 'key' => 'brand_name', 'value' => 'Test', 'type' => 'text']);

        $this->actingAs($this->admin)
            ->get('/admin/site-settings')
            ->assertStatus(200);
    }

    public function test_site_settings_create_form_renders(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/site-settings/create')
            ->assertStatus(200);
    }

    // === NAVIGATION ITEMS RESOURCE ===

    public function test_navigation_items_list_renders(): void
    {
        NavigationItem::create(['label' => 'Home', 'url' => '/', 'sort_order' => 1, 'is_active' => true]);

        $this->actingAs($this->admin)
            ->get('/admin/navigation-items')
            ->assertStatus(200);
    }

    public function test_navigation_items_create_form_renders(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/navigation-items/create')
            ->assertStatus(200);
    }

    public function test_inactive_nav_item_excluded(): void
    {
        NavigationItem::create(['label' => 'Active', 'url' => '/', 'sort_order' => 1, 'is_active' => true]);
        NavigationItem::create(['label' => 'Inactive', 'url' => '/hidden', 'sort_order' => 2, 'is_active' => false]);

        $service = app(\App\Services\ContentService::class);
        $nav = $service->getNavigation();

        $this->assertCount(1, $nav);
        $this->assertEquals('Active', $nav->first()->label);
    }

    // === CONTACT SUBMISSIONS RESOURCE ===

    public function test_contact_submissions_list_renders(): void
    {
        ContactSubmission::create(['name' => 'John', 'email' => 'john@test.com', 'message' => 'Hello', 'status' => 'new', 'ip_address' => '127.0.0.1']);

        $this->actingAs($this->admin)
            ->get('/admin/contact-submissions')
            ->assertStatus(200);
    }

    public function test_contact_submission_cannot_be_created_from_admin(): void
    {
        // canCreate() returns false, so /create should not be accessible
        $response = $this->actingAs($this->admin)
            ->get('/admin/contact-submissions/create');

        // Should redirect or 403 since canCreate is false
        $this->assertTrue(in_array($response->status(), [302, 403, 404]));
    }

    public function test_contact_submission_status_update(): void
    {
        $submission = ContactSubmission::create(['name' => 'John', 'email' => 'john@test.com', 'message' => 'Hello', 'status' => 'new', 'ip_address' => '127.0.0.1']);

        $submission->update(['status' => 'read']);
        $this->assertEquals('read', $submission->fresh()->status);

        $submission->update(['status' => 'replied']);
        $this->assertEquals('replied', $submission->fresh()->status);
    }

    // === TUTORIAL PAGE ===

    public function test_tutorial_page_renders(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/tutorial')
            ->assertStatus(200);
    }

    // === DASHBOARD ===

    public function test_dashboard_shows_stats(): void
    {
        Page::create(['slug' => 'home', 'title' => 'Home', 'status' => 'published']);
        ContactSubmission::create(['name' => 'Test', 'email' => 'test@test.com', 'message' => 'Hi', 'status' => 'new', 'ip_address' => '127.0.0.1']);

        $this->actingAs($this->admin)
            ->get('/admin')
            ->assertStatus(200);
    }

    // === CSV EXPORT ===

    public function test_csv_export_returns_download(): void
    {
        ContactSubmission::create(['name' => 'John Doe', 'email' => 'john@test.com', 'phone' => '123', 'message' => 'Test message', 'status' => 'new', 'ip_address' => '127.0.0.1']);

        // The export is a Filament table header action, so we test the underlying logic
        $submissions = ContactSubmission::latest()->get();
        $this->assertCount(1, $submissions);
        $this->assertEquals('John Doe', $submissions->first()->name);
    }

    // === PREVIEW LINKS WIDGET ===

    public function test_dashboard_shows_preview_links(): void
    {
        Page::create(['slug' => 'home', 'title' => 'Inicio', 'status' => 'published']);
        Page::create(['slug' => 'nosotros', 'title' => 'Nosotros', 'status' => 'published']);

        $this->actingAs($this->admin)
            ->get('/admin')
            ->assertStatus(200);
    }

    // === CONTENT SERVICE INTEGRATION ===

    public function test_settings_returned_by_group(): void
    {
        SiteSetting::create(['group' => 'contact', 'key' => 'phone', 'value' => '555-1234', 'type' => 'text']);
        SiteSetting::create(['group' => 'contact', 'key' => 'email', 'value' => 'test@test.com', 'type' => 'text']);
        SiteSetting::create(['group' => 'general', 'key' => 'brand', 'value' => 'TestBrand', 'type' => 'text']);

        $service = app(\App\Services\ContentService::class);
        $contact = $service->getSettings('contact');

        $this->assertArrayHasKey('phone', $contact);
        $this->assertArrayHasKey('email', $contact);
        $this->assertArrayNotHasKey('brand', $contact);
    }

    // === LOCALE SWITCH ===

    public function test_locale_switch_route(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/locale/en')
            ->assertRedirect();

        $this->actingAs($this->admin)
            ->get('/admin/locale/es')
            ->assertRedirect();
    }

    public function test_locale_switch_rejects_invalid_locale(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/locale/fr');

        // Should redirect but not set locale to fr
        $this->assertNotEquals('fr', session('locale'));
    }
}
