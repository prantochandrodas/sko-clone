<?php

namespace Tests\Feature;

use App\Models\OrganizationType;
use App\Models\User;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Mckenziearts\Notify\Enums\NotificationType;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class NotifyIntegrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_registration_has_translated_native_validation_feedback(): void
    {
        $this->seed(TranslationSeeder::class);
        $this->withSession(['locale' => 'en'])->get(route('frontend.registration'))
            ->assertOk()->assertSee('data-validation-message="Please check the highlighted field"', false)
            ->assertSee('assets/admin/notifications.js?v=', false);
    }

    public function test_legacy_flash_messages_use_notify_once_and_are_escaped(): void
    {
        $message = 'Saved <img src=x onerror=alert(1)>';
        $response = $this->withSession(['status' => $message])->get('/login');
        $response->assertOk()->assertSee('vendor/mckenziearts/laravel-notify/dist/notify.css', false)
            ->assertSee('vendor/mckenziearts/laravel-notify/dist/notify.js', false)->assertSee('id="appNotifications"', false)
            ->assertSee('&lt;img', false)->assertDontSee($message, false)->assertDontSee('class="auth-status"', false)->assertSessionMissing('notify');
        $response->assertSee('<script type="module" src="'.asset('vendor/mckenziearts/laravel-notify/dist/notify.js').'">', false);
        $this->assertSame(1, substr_count($response->getContent(), 'Saved &lt;img'));
        $this->get('/login')->assertDontSee('Saved &lt;img', false);
    }

    public function test_validation_errors_are_shown_in_notify_without_duplicate_banners(): void
    {
        $this->seed(TranslationSeeder::class);
        $this->post(route('login.store'), ['login' => '', 'password' => ''])->assertSessionHasErrors(['login', 'password']);
        $this->get('/login')->assertOk()->assertSee('ইমেইল অথবা ইউজারনেম লিখুন')->assertSee('পাসওয়ার্ড লিখুন')
            ->assertDontSee('class="auth-errors"', false)->assertSee('border-red-500', false)->assertSessionMissing('notify');
    }

    public function test_native_notify_messages_render_and_are_consumed(): void
    {
        $this->seed(TranslationSeeder::class);
        notify()->success()->title('Native success')->message('Native message')->send();
        $this->assertSame(NotificationType::Success, session('notify.type'));
        $this->get('/')->assertOk()->assertSee('Native success')->assertSee('Native message')->assertSessionMissing('notify');
        $this->get('/')->assertDontSee('Native message');
    }

    public function test_admin_flashes_use_the_same_notify_component(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('organization-types.view', 'web'));
        $response = $this->actingAs($user)->withSession(['success' => 'Organization saved'])->get(route('admin.organization-types.index'));
        $response->assertOk()->assertSee('Organization saved')->assertSee('assets/admin/notifications.js', false)
            ->assertDontSee('class="design-notice"', false)->assertDontSee('id="toastMessage"', false);
        $this->assertSame(1, substr_count($response->getContent(), 'Organization saved'));
    }

    public function test_notification_titles_and_existing_success_messages_are_translated(): void
    {
        $this->seed(TranslationSeeder::class);
        $this->withSession(['locale' => 'en', 'status' => 'সিস্টেম সেটিংস সংরক্ষণ করা হয়েছে।'])->get('/login')->assertOk()->assertSee('System settings saved');
        $this->withSession(['locale' => 'bn', 'success' => 'Changes saved successfully'])->get('/')->assertOk()->assertSee('পরিবর্তন সফলভাবে সংরক্ষিত হয়েছে')->assertSee('সফল');
    }

    public function test_delete_confirmation_templates_are_present_for_authorized_actions(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo([Permission::findOrCreate('organization-types.view', 'web'), Permission::findOrCreate('organization-types.delete', 'web')]);
        $type = OrganizationType::factory()->create();
        $this->actingAs($user)->get(route('admin.organization-types.index'))->assertOk()
            ->assertSee('data-confirm=', false)->assertSee(route('admin.organization-types.destroy', $type), false)
            ->assertSee('id="appNotifyTemplate-warning"', false)->assertSee('data-confirm-label=', false);
    }
}
