<?php

namespace Tests\Feature;

use App\Helpers\SystemSettings;
use App\Models\Organization;
use App\Models\SystemSetting;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class SystemSettingsIntegrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_helpers_use_defaults_and_preserve_false_zero_and_empty_values(): void
    {
        SystemSetting::factory()->create(['values' => [
            ...SystemSetting::defaults(),
            'features' => ['membership' => false],
            'renewal_reminder_days' => 0,
            'meta_description' => '',
        ]]);

        $this->assertFalse(system_feature_enabled('membership'));
        $this->assertTrue(system_feature_enabled('public_website'));
        $this->assertFalse(system_feature_enabled('unknown'));
        $this->assertSame(0, system_setting('renewal_reminder_days', 30));
        $this->assertSame('', system_setting('meta_description', 'fallback'));
        $this->assertSame('fallback', system_setting('unknown', 'fallback'));
        $this->assertSame(asset('favicon.ico'), system_branding()['favicon_url']);
        $this->assertNull(system_branding()['logo_url']);
        $this->assertNull(system_branding()['banner_url']);
    }

    public function test_repeated_helpers_share_one_settings_query(): void
    {
        SystemSetting::factory()->create();
        app(SystemSettings::class)->forget();
        DB::flushQueryLog();
        DB::enableQueryLog();

        try {
            for ($lookup = 0; $lookup < 10; $lookup++) {
                system_setting('system_name');
                system_settings();
                system_branding();
                system_feature_enabled('membership');
            }
            $queries = array_filter(DB::getQueryLog(), fn (array $query): bool => str_contains($query['query'], 'from "system_settings"'));
        } finally {
            DB::disableQueryLog();
            DB::flushQueryLog();
        }

        $this->assertCount(1, $queries);
    }

    public function test_model_changes_refresh_helpers_without_a_cache_clear(): void
    {
        $setting = SystemSetting::factory()->create(['values' => [...SystemSetting::defaults(), 'system_name' => 'First Name']]);
        $this->assertSame('First Name', system_setting('system_name'));

        $setting->update(['values' => [...$setting->values, 'system_name' => 'Second Name']]);

        $this->assertSame('Second Name', system_setting('system_name'));
        $setting->delete();
        $this->assertSame('SKO Management System', system_setting('system_name'));
    }

    public function test_login_and_frontend_use_global_branding_seo_and_locale(): void
    {
        SystemSetting::factory()->create([
            'values' => [
                ...SystemSetting::defaults(), 'system_name' => 'Example Organization',
                'short_name' => 'EXO', 'website_title' => 'Example Website',
                'meta_description' => 'Custom site description', 'keywords' => 'example, organization',
                'locale' => 'en', 'slogan_en' => 'Custom English Slogan',
            ],
            'logo_path' => 'uploads/settings/branding/logo.png',
            'favicon_path' => 'uploads/settings/branding/icon.png',
        ]);

        $this->get('/login')->assertOk()->assertSee('Example Organization')->assertSee('EXO')
            ->assertSee('Custom English Slogan')
            ->assertSee('<html lang="en">', false)
            ->assertSee(asset('uploads/settings/branding/logo.png'), false)
            ->assertSee(asset('uploads/settings/branding/icon.png'), false)
            ->assertSee('window.systemSettings = ', false);
        $this->get('/')->assertOk()->assertSee('<title>Example Website</title>', false)
            ->assertSee('content="Custom site description"', false)->assertSee('content="example, organization"', false);
        $this->assertSame('en', app()->getLocale());
        $this->assertSame('Example Organization', config('app.name'));
    }

    public function test_date_and_currency_helpers_use_saved_preferences(): void
    {
        SystemSetting::factory()->create(['values' => [
            ...SystemSetting::defaults(), 'timezone' => 'Asia/Dhaka',
            'date_format' => 'd/m/Y', 'time_format' => 'H:i', 'currency' => 'USD', 'locale' => 'en',
        ]]);

        $this->assertSame('02/01/2026', system_date('2026-01-01 23:30:00 UTC'));
        $this->assertSame('02/01/2026 05:30', system_datetime('2026-01-01 23:30:00 UTC'));
        $this->assertSame('Asia/Dhaka', system_now()->getTimezone()->getName());
        $this->assertSame('$ 1,234.50', system_money(1234.5));
        $this->assertSame('—', system_datetime(null));
    }

    public function test_public_portal_switch_does_not_block_login_or_admin(): void
    {
        SystemSetting::factory()->create(['values' => [...SystemSetting::defaults(), 'features' => ['public_website' => false]]]);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('dashboard.view', 'web'));

        $this->get('/')->assertNotFound();
        $this->get('/login')->assertOk();
        $this->actingAs($user)->get('/admin/dashboard')->assertOk();
    }

    public function test_disabled_features_hide_matching_navigation_and_header_controls(): void
    {
        SystemSetting::factory()->create(['values' => [
            ...SystemSetting::defaults(),
            'features' => ['membership' => false, 'events' => false, 'notifications' => false, 'messaging' => false],
        ]]);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('dashboard.view', 'web'));

        $this->actingAs($user)->get('/admin/dashboard')->assertOk()
            ->assertDontSee('data-target="member"', false)
            ->assertDontSee('data-target="events"', false)
            ->assertDontSee('title="Notifications"', false)
            ->assertDontSee('title="Messages"', false);
    }

    public function test_complaint_navigation_respects_its_own_feature_switch(): void
    {
        SystemSetting::factory()->create(['values' => [
            ...SystemSetting::defaults(), 'features' => ['services' => false, 'complaints' => true],
        ]]);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('dashboard.view', 'web'));

        $this->actingAs($user)->get('/admin/dashboard')->assertOk()
            ->assertSee('data-target="services"', false)->assertSee('অভিযোগ তালিকা');
    }

    public function test_saved_page_size_applies_to_all_server_lists(): void
    {
        $this->seed(PermissionSeeder::class);
        SystemSetting::factory()->create(['values' => [...SystemSetting::defaults(), 'per_page' => 10]]);
        for ($role = 0; $role < 12; $role++) {
            Role::create(['name' => 'Role '.$role, 'guard_name' => 'web']);
        }
        User::factory()->count(12)->create();
        $user = User::factory()->create();
        $user->givePermissionTo(['roles.view', 'permissions.view', 'users.assign-roles']);

        $this->actingAs($user)->get('/admin/roles')->assertOk()
            ->assertViewHas('roles', fn ($paginator): bool => $paginator->perPage() === 10 && $paginator->count() === 10);
        $this->get('/admin/permissions')->assertOk()
            ->assertViewHas('permissions', fn ($paginator): bool => $paginator->perPage() === 10 && $paginator->count() === 10);
        $this->get('/admin/user-roles')->assertOk()
            ->assertViewHas('users', fn ($paginator): bool => $paginator->perPage() === 10 && $paginator->count() === 10);
    }

    public function test_user_lists_and_create_form_use_saved_view_size_and_organization(): void
    {
        $this->seed(PermissionSeeder::class);
        SystemSetting::factory()->create(['values' => [
            ...SystemSetting::defaults(), 'per_page' => 50, 'default_view' => 'grid', 'default_organization' => 'My Organization',
        ]]);
        $user = User::factory()->create();
        $user->givePermissionTo(['users.view', 'users.create', 'users.assign-roles']);
        $organization = Organization::factory()->create(['name_en' => 'My Organization']);

        $this->actingAs($user)->get('/admin/users')->assertOk()
            ->assertSee('users-view-grid')
            ->assertSee('value="50" selected', false);
        $this->get('/admin/users/create')->assertOk()->assertViewHas('user', fn (User $formUser): bool => $formUser->assignedOrganizations->modelKeys() === [$organization->id]);
    }

    public function test_settings_update_is_visible_immediately_and_on_next_request(): void
    {
        SystemSetting::factory()->create(['values' => [...SystemSetting::defaults(), 'system_name' => 'Before Update']]);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));
        $this->assertSame('Before Update', system_setting('system_name'));

        $this->actingAs($user)->put('/admin/settings', [...SystemSetting::defaults(), 'system_name' => 'After Update'])->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('After Update', system_setting('system_name'));
        $this->get('/admin/settings/edit')->assertOk()->assertSee('After Update');
    }

    public function test_missing_settings_table_uses_safe_defaults(): void
    {
        Schema::drop('system_settings');
        app(SystemSettings::class)->forget();

        $this->assertSame('SKO Management System', system_setting('system_name'));
        $this->get('/login')->assertOk();
    }

    public function test_settings_json_and_branding_escape_script_content(): void
    {
        $unsafe = '</script><script>alert(1)</script>';
        SystemSetting::factory()->create(['values' => [...SystemSetting::defaults(), 'system_name' => $unsafe]]);

        $this->get('/login')->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false)
            ->assertSee('window.systemSettings = ', false);
    }

    public function test_website_banner_renders_above_navbar_on_all_frontend_pages(): void
    {
        SystemSetting::factory()->create([
            'values' => [...SystemSetting::defaults(), 'website_title' => 'SKO Test Portal'],
            'banner_path' => null,
        ]);

        $this->get('/')->assertOk()->assertDontSee('class="site-banner"', false);

        SystemSetting::current()->update(['banner_path' => 'uploads/settings/branding/site-banner.webp']);
        $bannerUrl = asset('uploads/settings/branding/site-banner.webp');

        foreach (['/', '/about', '/contact', '/notices'] as $page) {
            $html = $this->get($page)->assertOk()
                ->assertSee($bannerUrl, false)
                ->assertSee('alt="SKO Test Portal"', false)
                ->getContent();

            $bannerPos = strpos($html, 'class="site-banner"');
            $headerPos = strpos($html, '<header class="site-header');
            $this->assertNotFalse($bannerPos, "Banner missing on {$page}");
            $this->assertNotFalse($headerPos, "Navbar header missing on {$page}");
            $this->assertTrue($bannerPos < $headerPos, "Banner must appear above navbar on {$page}");
        }
    }
}
