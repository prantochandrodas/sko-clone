<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WebsiteItem;
use Database\Seeders\HomepageFooterSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class HomepageFooterTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function editor(): User
    {
        $user = User::factory()->create();
        foreach (['view', 'create', 'edit', 'delete'] as $action) {
            $user->givePermissionTo(Permission::findOrCreate('website.'.$action, 'web'));
        }
        foreach (array_keys(WebsiteItem::TYPES) as $type) {
            $user->givePermissionTo(Permission::findOrCreate(WebsiteItem::viewPermission($type), 'web'));
        }

        return $user;
    }

    private function item(string $type, string $title, array $attributes = []): WebsiteItem
    {
        return WebsiteItem::factory()->create(['type' => $type, 'title_en' => $title, 'title_bn' => 'শিক্ষক কর্মচারী কল্যাণ', 'settings' => [], ...$attributes]);
    }

    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('profile.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='));
    }

    public function test_homepage_uses_saved_services_leaders_and_campaign_content(): void
    {
        $service = $this->item('service', 'Teacher welfare service', ['subtitle_en' => 'Welfare assistance', 'link' => null, 'settings' => ['color' => 'pink']]);
        $leader = $this->item('leader', 'Farhana Akter', ['subtitle_en' => 'Teacher coordinator', 'image_path' => 'assets/frontend/sko/assets/images/leader-01.jpg', 'settings' => ['body_en' => 'Works for teacher welfare', 'organization_en' => 'Dhaka Teacher Alliance', 'phone' => '+8801700000001', 'email' => 'teacher@example.test']]);
        $this->item('campaign', 'Teacher rights campaign', ['image_path' => 'assets/frontend/sko/assets/images/campaign-video.jpg', 'link' => 'https://www.youtube.com/watch?v=teacher-demo', 'settings' => ['duration' => '03:26']]);
        $this->item('service', 'Hidden service', ['is_active' => false]);
        $this->item('leader', 'Hidden leader', ['is_active' => false]);
        $this->withSession(['locale' => 'en'])->get(route('home'))->assertOk()->assertSee('Teacher welfare service')->assertSee('Farhana Akter')
            ->assertSee('Teacher rights campaign')->assertSee('03:26')->assertSee('data-bio="Works for teacher welfare"', false)
            ->assertSee('data-email="teacher@example.test"', false)->assertSee(route('frontend.services.show', $service), false)
            ->assertDontSee('Hidden service')->assertDontSee('Hidden leader');
        $this->get(route('frontend.leadership'))->assertOk()->assertSee('Farhana Akter')->assertSee(route('frontend.leadership.show', $leader), false);
        $this->get(route('frontend.leadership.show', $leader))->assertOk()->assertSee('Dhaka Teacher Alliance')->assertSee('Works for teacher welfare');
        $this->get(route('frontend.member-services'))->assertOk()->assertSee('Teacher welfare service');
        $this->get(route('frontend.services.show', $service))->assertOk()->assertSee('Welfare assistance');
        $this->get(route('frontend.services.show', $leader))->assertNotFound();
        $this->withSession(['locale' => 'bn'])->get(route('home'))->assertOk()->assertSee('শিক্ষক কর্মচারী কল্যাণ')->assertSee('০৩:২৬')->assertDontSee('Teacher rights campaign');
    }

    public function test_saved_footer_is_shared_on_all_public_pages_and_localized(): void
    {
        $this->item('footer', 'Teacher Employee Alliance', ['title_bn' => 'শিক্ষক কর্মচারী ঐক্য', 'image_path' => 'assets/frontend/sko/assets/images/white-logo.png', 'settings' => ['body_en' => 'Working for teacher welfare', 'body_bn' => 'শিক্ষক কল্যাণে কাজ করি', 'address_en' => 'Dhaka teachers centre', 'address_bn' => 'ঢাকা শিক্ষক কেন্দ্র', 'phone' => '+8801700000001', 'email' => 'office@example.test', 'website' => 'https://example.test', 'copyright_en' => 'Teacher Alliance copyright']]);
        $this->item('footer-link', 'Quick teacher link', ['link' => '/registration', 'settings' => ['group' => 'quick']]);
        $this->item('footer-link', 'Teacher guidelines', ['link' => '/guidelines', 'settings' => ['group' => 'legal']]);
        $this->item('social-link', 'Teacher Facebook', ['link' => 'https://www.facebook.com/example', 'icon' => 'fa-facebook-f']);
        $this->item('social-link', 'Hidden social link', ['is_active' => false]);
        foreach (['home', 'frontend.about', 'frontend.news'] as $route) {
            $this->withSession(['locale' => 'en'])->get(route($route))->assertOk()->assertSee('Working for teacher welfare')->assertSee('Dhaka teachers centre')
                ->assertSee('office@example.test')->assertSee('Quick teacher link')->assertSee('Teacher guidelines')->assertSee('Teacher Facebook')->assertSee('Teacher Alliance copyright')->assertDontSee('Hidden social link');
        }
        $this->withSession(['locale' => 'bn'])->get(route('home'))->assertOk()->assertSee('ঢাকা শিক্ষক কেন্দ্র')->assertSee('শিক্ষক কল্যাণে কাজ করি')->assertDontSee('Working for teacher welfare');
    }

    #[TestWith(['service'])]
    #[TestWith(['leader'])]
    #[TestWith(['campaign'])]
    #[TestWith(['footer'])]
    #[TestWith(['footer-link'])]
    #[TestWith(['social-link'])]
    public function test_editor_can_create_edit_and_delete_new_content_types(string $type): void
    {
        Storage::fake('uploads');
        $payload = ['type' => $type, 'title_bn' => 'শিক্ষক কল্যাণ', 'title_en' => 'Teacher welfare', 'sort_order' => 1, 'is_active' => 1, 'link' => 'https://example.test/teachers', 'settings' => ['group' => 'quick', 'duration' => '03:26', 'color' => 'green', 'phone' => '+8801700000001', 'email' => 'teacher@example.test']];
        if (in_array($type, ['leader', 'campaign'], true)) {
            $payload['image'] = $this->image();
        }
        $this->actingAs($this->editor())->get(route('admin.website-items.create', ['type' => $type]))->assertOk();
        $this->post(route('admin.website-items.store'), $payload)->assertSessionHasNoErrors();
        $item = WebsiteItem::where('type', $type)->firstOrFail();
        $this->get(route('admin.website-items.edit', $item))->assertOk()->assertSee('Teacher welfare');
        unset($payload['image']);
        $this->put(route('admin.website-items.update', $item), [...$payload, 'is_active' => 0])->assertSessionHasNoErrors();
        $this->assertFalse($item->fresh()->is_active);
        $this->delete(route('admin.website-items.destroy', $item))->assertRedirect();
        $this->assertDatabaseMissing('website_items', ['id' => $item->id]);
    }

    public function test_invalid_footer_contacts_links_and_campaign_duration_are_rejected(): void
    {
        $payload = ['type' => 'footer', 'title_bn' => 'শিক্ষক কল্যাণ', 'title_en' => 'Teacher welfare', 'sort_order' => 1, 'is_active' => 1, 'settings' => ['email' => 'invalid-email', 'phone' => 'javascript:alert(1)', 'website' => 'javascript:alert(1)']];
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), $payload)->assertSessionHasErrors(['settings.email', 'settings.phone', 'settings.website']);
        $this->post(route('admin.website-items.store'), [...$payload, 'type' => 'campaign', 'settings' => ['duration' => '03:99']])->assertSessionHasErrors(['image', 'link', 'settings.duration']);
        $this->post(route('admin.website-items.store'), [...$payload, 'type' => 'footer-link', 'settings' => ['group' => 'unknown'], 'link' => '//invalid.example.test'])->assertSessionHasErrors(['settings.group', 'link']);
    }

    public function test_unpublished_services_and_leaders_cannot_be_opened_and_management_requires_permission(): void
    {
        $item = $this->item('service', 'Hidden service', ['is_active' => false]);
        $this->get(route('frontend.services.show', $item))->assertNotFound();
        $this->actingAs(User::factory()->create())->get(route('admin.website-items.index', ['type' => 'footer']))->assertForbidden();
        $this->delete(route('admin.website-items.destroy', $item))->assertForbidden();
    }

    public function test_seeder_preserves_edited_footer_and_service_records(): void
    {
        $this->seed(HomepageFooterSeeder::class);
        $this->assertDatabaseCount('website_items', 18);
        $footer = WebsiteItem::where('type', 'footer')->firstOrFail();
        $footer->update(['title_en' => 'Edited teacher footer']);
        $this->seed(HomepageFooterSeeder::class);
        $this->assertDatabaseCount('website_items', 18);
        $this->assertSame('Edited teacher footer', $footer->fresh()->title_en);
    }
}
