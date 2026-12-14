<?php

namespace Tests\Feature;

use App\Models\SystemSetting;
use App\Models\User;
use Database\Seeders\SystemSettingSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class SystemSettingTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    #[TestWith(['/admin/settings'])]
    #[TestWith(['/admin/settings/edit'])]
    public function test_guests_are_redirected_to_login(string $path): void
    {
        $this->get($path)->assertRedirect(route('login'));
    }

    public function test_view_permission_shows_settings_without_edit_controls(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.view', 'web'));

        $this->actingAs($user)->get(route('admin.settings.index'))->assertOk()
            ->assertViewIs('admin.settings.index')
            ->assertSee('General System Settings')
            ->assertSee('SKO Management System')
            ->assertSee('/assets/admin/settings.css', false)
            ->assertDontSee(route('admin.settings.edit'), false);
        $this->get(route('admin.settings.edit'))->assertForbidden();
        $this->put(route('admin.settings.update'), SystemSetting::defaults())->assertForbidden();
        $this->assertDatabaseCount('system_settings', 0);
    }

    public function test_users_without_settings_permission_cannot_view_or_edit(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.settings.index'))->assertForbidden();
        $this->get(route('admin.settings.edit'))->assertForbidden();
        $this->put(route('admin.settings.update'), SystemSetting::defaults())->assertForbidden();
    }

    public function test_edit_permission_opens_form_and_saves_settings_with_editor_identity(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));
        $payload = [...SystemSetting::defaults(), 'system_name' => 'Updated SKO', 'per_page' => '50'];

        $this->actingAs($user)->get(route('admin.settings.edit'))->assertOk()
            ->assertViewIs('admin.settings.edit')
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('/assets/admin/settings.js', false);
        $this->put(route('admin.settings.update'), $payload)
            ->assertRedirect(route('admin.settings.edit'))->assertSessionHas('status');

        $setting = SystemSetting::current();
        $this->assertSame('Updated SKO', $setting->values['system_name']);
        $this->assertSame(50, $setting->values['per_page']);
        $this->assertSame($user->id, $setting->updated_by);
        $this->assertDatabaseCount('system_settings', 1);
    }

    public function test_bilingual_registration_oaths_are_saved_and_rendered_in_the_selected_language(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));
        $bangla = 'আমি ঘোষণা করছি যে আমার দেওয়া সকল তথ্য সত্য ও সঠিক';
        $english = 'I confirm that my information is correct <strong>and complete</strong>';

        $this->actingAs($user)->get(route('admin.settings.edit'))->assertOk()
            ->assertSee('name="registration_oath_bn"', false)
            ->assertSee('name="registration_oath_en"', false);
        $this->put(route('admin.settings.update'), [...SystemSetting::defaults(), 'registration_oath_bn' => $bangla, 'registration_oath_en' => $english])
            ->assertSessionHasNoErrors();

        $this->assertSame($bangla, SystemSetting::current()->resolvedValues()['registration_oath_bn']);
        $this->assertSame($english, SystemSetting::current()->resolvedValues()['registration_oath_en']);
        $this->withSession(['locale' => 'bn'])->get(route('frontend.registration'))->assertOk()->assertSee($bangla);
        $this->withSession(['locale' => 'en'])->get(route('frontend.registration'))->assertOk()
            ->assertSee($english)->assertDontSee($english, false);
    }

    #[TestWith(['registration_oath_bn'])]
    #[TestWith(['registration_oath_en'])]
    public function test_registration_oath_settings_cannot_be_empty(string $field): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));

        $this->actingAs($user)->put(route('admin.settings.update'), [...SystemSetting::defaults(), $field => ''])
            ->assertSessionHasErrors($field);

        $this->assertDatabaseCount('system_settings', 0);
    }

    public function test_omitted_switches_are_saved_as_false_and_updates_reuse_the_same_record(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));
        $setting = SystemSetting::factory()->create();
        $payload = SystemSetting::defaults();
        unset($payload['features'], $payload['auto_approve_membership']);

        $this->actingAs($user)->put(route('admin.settings.update'), $payload)->assertRedirect(route('admin.settings.edit'));

        $saved = $setting->fresh()->values;
        $this->assertFalse($saved['auto_approve_membership']);
        foreach ($saved['features'] as $enabled) {
            $this->assertFalse($enabled);
        }
        $this->assertDatabaseCount('system_settings', 1);
    }

    public function test_invalid_configuration_does_not_change_saved_settings(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));
        $setting = SystemSetting::factory()->create();

        $this->actingAs($user)->from(route('admin.settings.edit'))->put(route('admin.settings.update'), [
            ...SystemSetting::defaults(), 'system_name' => '', 'timezone' => 'Invalid/Zone', 'per_page' => 999,
        ])->assertRedirect(route('admin.settings.edit'))->assertSessionHasErrors(['system_name', 'timezone', 'per_page']);

        $this->assertSame('SKO Management System', $setting->fresh()->values['system_name']);
    }

    public function test_logo_replacement_uses_common_upload_path_and_removes_old_file(): void
    {
        Storage::fake('uploads');
        Storage::disk('uploads')->put('settings/branding/old.png', 'old logo');
        $setting = SystemSetting::factory()->create(['logo_path' => 'uploads/settings/branding/old.png']);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));
        $file = UploadedFile::fake()->createWithContent('logo.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='));

        $this->actingAs($user)->put(route('admin.settings.update'), [...SystemSetting::defaults(), 'logo' => $file])
            ->assertRedirect(route('admin.settings.edit'))->assertSessionHasNoErrors();

        $path = $setting->fresh()->logo_path;
        $this->assertStringStartsWith('uploads/settings/branding/', $path);
        Storage::disk('uploads')->assertExists(substr($path, strlen('uploads/')));
        Storage::disk('uploads')->assertMissing('settings/branding/old.png');
    }

    public function test_logo_and_favicon_can_be_removed(): void
    {
        Storage::fake('uploads');
        Storage::disk('uploads')->put('settings/branding/logo.png', 'logo');
        Storage::disk('uploads')->put('settings/branding/favicon.png', 'favicon');
        $setting = SystemSetting::factory()->create([
            'logo_path' => 'uploads/settings/branding/logo.png',
            'favicon_path' => 'uploads/settings/branding/favicon.png',
        ]);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));

        $this->actingAs($user)->put(route('admin.settings.update'), [...SystemSetting::defaults(), 'remove_logo' => '1', 'remove_favicon' => '1'])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertNull($setting->fresh()->logo_path);
        $this->assertNull($setting->fresh()->favicon_path);
        Storage::disk('uploads')->assertMissing(['settings/branding/logo.png', 'settings/branding/favicon.png']);
    }

    public function test_non_image_branding_uploads_are_rejected(): void
    {
        Storage::fake('uploads');
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));

        $this->actingAs($user)->put(route('admin.settings.update'), [
            ...SystemSetting::defaults(),
            'logo' => UploadedFile::fake()->createWithContent('script.php', '<?php echo "bad";'),
        ])->assertSessionHasErrors('logo');

        $this->assertDatabaseCount('system_settings', 0);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_view_escapes_stored_settings_and_menu_has_the_real_link(): void
    {
        $unsafe = '<script>alert(1)</script>';
        SystemSetting::factory()->create(['values' => [...SystemSetting::defaults(), 'system_name' => $unsafe]]);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.view', 'web'));

        $this->actingAs($user)->get(route('admin.settings.index'))->assertOk()
            ->assertSee($unsafe)->assertDontSee($unsafe, false)
            ->assertSee(route('admin.settings.index'), false);
    }

    public function test_default_seeder_preserves_edited_settings(): void
    {
        SystemSetting::factory()->create(['values' => [...SystemSetting::defaults(), 'system_name' => 'Saved Custom Name']]);

        $this->seed(SystemSettingSeeder::class);
        $this->seed(SystemSettingSeeder::class);

        $this->assertDatabaseCount('system_settings', 1);
        $this->assertSame('Saved Custom Name', SystemSetting::current()->values['system_name']);
    }

    #[TestWith(['logo'])]
    #[TestWith(['favicon'])]
    public function test_branding_upload_works_when_the_temporary_real_path_cannot_be_resolved(string $field): void
    {
        Storage::fake('uploads');
        Storage::disk('uploads')->put('settings/branding/previous.png', 'previous image');
        $setting = SystemSetting::factory()->create([$field.'_path' => 'uploads/settings/branding/previous.png']);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));
        $source = UploadedFile::fake()->createWithContent('branding.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='));
        $upload = new class($source->getPathname(), 'branding.png', 'image/png', UPLOAD_ERR_OK, true) extends UploadedFile
        {
            public function getRealPath(): string|false
            {
                return false;
            }
        };

        $this->actingAs($user)->put(route('admin.settings.update'), [...SystemSetting::defaults(), $field => $upload])
            ->assertRedirect(route('admin.settings.edit'))->assertSessionHasNoErrors();

        $path = $setting->fresh()->{$field.'_path'};
        $this->assertStringStartsWith('uploads/settings/branding/', $path);
        Storage::disk('uploads')->assertExists(substr($path, strlen('uploads/')));
        Storage::disk('uploads')->assertMissing('settings/branding/previous.png');
        $this->assertSame(file_get_contents($source->getPathname()), Storage::disk('uploads')->get(substr($path, strlen('uploads/'))));
    }

    #[TestWith(['logo', 2049, 1])]
    #[TestWith(['logo', 1, 2049])]
    #[TestWith(['logo', 4096, 512])]
    #[TestWith(['favicon', 257, 257])]
    #[TestWith(['favicon', 100, 50])]
    public function test_branding_uploads_accept_large_and_non_square_dimensions(string $field, int $width, int $height): void
    {
        Storage::fake('uploads');
        Storage::disk('uploads')->put('settings/branding/previous.png', 'previous image');
        $setting = SystemSetting::factory()->create([$field.'_path' => 'uploads/settings/branding/previous.png']);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));

        $response = $this->actingAs($user)->put(route('admin.settings.update'), [...SystemSetting::defaults(), $field => UploadedFile::fake()->image('branding.png', $width, $height)]);

        $response->assertSessionHasNoErrors()->assertRedirect(route('admin.settings.edit'));
        $path = $setting->fresh()->{$field.'_path'};
        $this->assertNotSame('uploads/settings/branding/previous.png', $path);
        Storage::disk('uploads')->assertExists(substr($path, strlen('uploads/')));
        Storage::disk('uploads')->assertMissing('settings/branding/previous.png');
        $this->assertCount(1, Storage::disk('uploads')->allFiles());
    }

    public function test_favicon_upload_has_no_file_size_validation(): void
    {
        Storage::fake('uploads');
        config(['uploads.max_size' => 1]);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII=');
        $favicon = UploadedFile::fake()->createWithContent('favicon.png', $png.str_repeat("\0", 300 * 1024));

        $this->actingAs($user)->put(route('admin.settings.update'), [...SystemSetting::defaults(), 'favicon' => $favicon])
            ->assertRedirect(route('admin.settings.edit'))->assertSessionHasNoErrors();

        $path = SystemSetting::current()->favicon_path;
        $this->assertNotNull($path);
        Storage::disk('uploads')->assertExists(substr($path, strlen('uploads/')));
    }

    public function test_website_banner_field_appears_below_website_title_and_supports_upload_replace_and_remove(): void
    {
        Storage::fake('uploads');
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.view', 'web'), Permission::findOrCreate('settings.edit', 'web'));

        $indexHtml = $this->actingAs($user)->get(route('admin.settings.index'))->assertOk()->getContent();
        $titlePos = strpos($indexHtml, 'id="setting-website_title"');
        $bannerPos = strpos($indexHtml, 'id="bannerPreview"');
        $metaPos = strpos($indexHtml, 'id="setting-meta_description"');
        $this->assertNotFalse($titlePos);
        $this->assertNotFalse($bannerPos);
        $this->assertNotFalse($metaPos);
        $this->assertTrue($titlePos < $bannerPos && $bannerPos < $metaPos);

        $editHtml = $this->get(route('admin.settings.edit'))->assertOk()->getContent();
        $this->assertStringContainsString('name="banner"', $editHtml);

        $firstBanner = UploadedFile::fake()->image('banner.webp', 1200, 220);
        $this->put(route('admin.settings.update'), [...SystemSetting::defaults(), 'banner' => $firstBanner])
            ->assertRedirect(route('admin.settings.index'))
            ->assertSessionHasNoErrors();

        $firstPath = SystemSetting::current()->banner_path;
        $this->assertNotNull($firstPath);
        $this->assertStringStartsWith('uploads/settings/branding/', $firstPath);
        Storage::disk('uploads')->assertExists(substr($firstPath, strlen('uploads/')));

        $secondBanner = UploadedFile::fake()->image('banner-new.png', 1200, 220);
        $this->put(route('admin.settings.update'), [...SystemSetting::defaults(), 'banner' => $secondBanner])
            ->assertRedirect(route('admin.settings.index'))
            ->assertSessionHasNoErrors();

        $secondPath = SystemSetting::current()->banner_path;
        $this->assertNotNull($secondPath);
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('uploads')->assertMissing(substr($firstPath, strlen('uploads/')));
        Storage::disk('uploads')->assertExists(substr($secondPath, strlen('uploads/')));

        $this->put(route('admin.settings.update'), [...SystemSetting::defaults(), 'remove_banner' => '1'])
            ->assertRedirect(route('admin.settings.index'))
            ->assertSessionHasNoErrors();

        $this->assertNull(SystemSetting::current()->banner_path);
        Storage::disk('uploads')->assertMissing(substr($secondPath, strlen('uploads/')));
    }

    public function test_non_image_website_banner_upload_is_rejected(): void
    {
        Storage::fake('uploads');
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('settings.edit', 'web'));

        $this->actingAs($user)->put(route('admin.settings.update'), [
            ...SystemSetting::defaults(),
            'banner' => UploadedFile::fake()->createWithContent('script.php', '<?php echo "bad";'),
        ])->assertSessionHasErrors('banner');

        $this->assertDatabaseCount('system_settings', 0);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }
}
