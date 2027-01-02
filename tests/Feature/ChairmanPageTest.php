<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WebsiteItem;
use Database\Seeders\ChairmanPageSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ChairmanPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function editor(): User
    {
        $user = User::factory()->create();
        foreach (['view', 'create', 'edit', 'delete'] as $action) {
            $user->givePermissionTo(Permission::findOrCreate('website.'.$action, 'web'));
        }
        $user->givePermissionTo(Permission::findOrCreate('website-chairman.view', 'web'));

        return $user;
    }

    private function messagePayload(): array
    {
        return [
            'type' => 'chairman',
            'title_bn' => 'চেয়ারম্যানের বাণী',
            'title_en' => "Chairman's Message",
            'subtitle_bn' => 'শিক্ষক ও কর্মচারীদের ঐক্যই আমাদের শক্তি।',
            'subtitle_en' => 'Unity of teachers and employees is our strength.',
            'settings' => [
                'group' => 'message',
                'body_bn' => "প্রিয় সহকর্মীবৃন্দ,\n\nশিক্ষক কর্মচারী ঐক্য জোট শিক্ষার মানোন্নয়নে কাজ করছে।\n\nসবাইকে ধন্যবাদ।",
                'body_en' => "Dear colleagues,\n\nTeacher Employee Unity Alliance works to improve education.\n\nThank you all.",
            ],
            'sort_order' => 5,
            'is_active' => 1,
        ];
    }

    public function test_chairman_page_renders_localized_content_reading_time_and_hides_inactive_items(): void
    {
        $this->seed([ChairmanPageSeeder::class, TranslationSeeder::class]);
        WebsiteItem::factory()->create([
            'type' => 'chairman',
            'title_en' => 'Hidden teacher highlight',
            'title_bn' => 'লুকানো বৈশিষ্ট্য',
            'settings' => ['group' => 'highlight'],
            'is_active' => false,
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.chairman'))
            ->assertOk()
            ->assertSee('Principal Md. Selim Bhuiyan')
            ->assertSee('Teacher Employee Unity Alliance (SKO)')
            ->assertSee('Educationist and researcher')
            ->assertSee('2 min read')
            ->assertSee('Secretary General&#039;s Message', false)
            ->assertDontSee('Hidden teacher highlight')
            ->assertDontSee('অধ্যক্ষ মো: সেলিম ভূইয়া');

        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.chairman'))
            ->assertOk()
            ->assertSee('অধ্যক্ষ মো: সেলিম ভূইয়া')
            ->assertSee('শিক্ষাবিদ ও গবেষক')
            ->assertSee('১ মিনিটে পড়ুন')
            ->assertDontSee('Principal Md. Selim Bhuiyan');
    }

    public function test_editor_can_manage_chairman_items_with_pagination_and_image_uploads(): void
    {
        Storage::fake('uploads');
        $editor = $this->editor();

        $this->actingAs($editor)
            ->get(route('admin.website-items.create', ['type' => 'chairman']))
            ->assertOk()
            ->assertSee('name="settings[group]"', false)
            ->assertSee('name="settings[organization_bn]"', false);

        $image = UploadedFile::fake()->createWithContent('chairman.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='));
        $signature = UploadedFile::fake()->createWithContent('signature.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='));
        $profilePayload = [
            'type' => 'chairman',
            'title_bn' => 'অধ্যক্ষ মো: সেলিম ভূইয়া',
            'title_en' => 'Principal Md. Selim Bhuiyan',
            'subtitle_bn' => 'চেয়ারম্যান',
            'subtitle_en' => 'Chairman',
            'settings' => [
                'group' => 'profile',
                'organization_bn' => 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)',
                'organization_en' => 'Teacher Employee Unity Alliance (SKO)',
            ],
            'sort_order' => 2,
            'is_active' => 1,
            'image' => $image,
            'signature' => $signature,
        ];

        $this->post(route('admin.website-items.store'), $profilePayload)->assertSessionHasNoErrors();
        $profile = WebsiteItem::firstOrFail();
        $oldImage = substr($profile->image_path, 8);
        $oldSignature = substr((string) ($profile->settings['signature_path'] ?? ''), 8);
        Storage::disk('uploads')->assertExists($oldImage);
        Storage::disk('uploads')->assertExists($oldSignature);

        $this->post(route('admin.website-items.store'), $this->messagePayload())->assertSessionHasNoErrors();

        WebsiteItem::factory()->count(10)->create([
            'type' => 'chairman',
            'settings' => ['group' => 'highlight'],
        ]);

        $this->get(route('admin.website-items.index', ['type' => 'chairman', 'per_page' => 10]))
            ->assertOk()
            ->assertViewHas('items', fn ($items) => $items->perPage() === 10 && $items->total() === 12)
            ->assertSee('class="app-pagination"', false);

        $newImage = UploadedFile::fake()->createWithContent('chairman-new.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='));
        unset($profilePayload['signature']);
        $this->put(route('admin.website-items.update', $profile), [...$profilePayload, 'image' => $newImage, 'title_en' => 'Updated Chairman'])
            ->assertSessionHasNoErrors();
        Storage::disk('uploads')->assertMissing($oldImage);
        $updatedImage = substr($profile->fresh()->image_path, 8);
        Storage::disk('uploads')->assertExists($updatedImage);
        Storage::disk('uploads')->assertExists($oldSignature);

        $this->get(route('frontend.chairman'))
            ->assertOk()
            ->assertSee($profile->fresh()->settings['signature_path'], false);

        $this->delete(route('admin.website-items.destroy', $profile))->assertRedirect();
        $this->assertDatabaseMissing('website_items', ['id' => $profile->id]);
        Storage::disk('uploads')->assertMissing($updatedImage);
        Storage::disk('uploads')->assertMissing($oldSignature);
    }

    public function test_invalid_chairman_inputs_and_unauthorized_changes_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.website-items.store'), $this->messagePayload())
            ->assertForbidden();

        $this->actingAs($this->editor())
            ->post(route('admin.website-items.store'), [...$this->messagePayload(), 'settings' => ['group' => 'unknown']])
            ->assertSessionHasErrors('settings.group');

        $this->post(route('admin.website-items.store'), [...$this->messagePayload(), 'settings' => ['group' => 'message']])
            ->assertSessionHasErrors('settings.body_bn');

        $this->post(route('admin.website-items.store'), [
            'type' => 'chairman',
            'title_bn' => 'মহাসচিবের বাণী',
            'title_en' => "Secretary General's Message",
            'settings' => ['group' => 'next'],
            'sort_order' => 8,
            'is_active' => 1,
        ])->assertSessionHasErrors('link');

        $this->post(route('admin.website-items.store'), [
            'type' => 'chairman',
            'title_bn' => 'মহাসচিবের বাণী',
            'title_en' => "Secretary General's Message",
            'link' => 'javascript:alert(1)',
            'settings' => ['group' => 'next'],
            'sort_order' => 8,
            'is_active' => 1,
        ])->assertSessionHasErrors('link');
    }

    public function test_chairman_seeder_is_idempotent_and_preserves_edits(): void
    {
        $this->seed(ChairmanPageSeeder::class);
        $this->assertDatabaseCount('website_items', 8);

        $profile = WebsiteItem::where('type', 'chairman')->where('settings->group', 'profile')->firstOrFail();
        $profile->update(['title_en' => 'Edited Chairman Name', 'is_active' => false]);

        $this->seed(ChairmanPageSeeder::class);
        $this->assertDatabaseCount('website_items', 8);
        $this->assertSame('Edited Chairman Name', $profile->fresh()->title_en);
        $this->assertFalse($profile->fresh()->is_active);
    }

    public function test_chairman_page_renders_empty_state_when_no_records_exist(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.chairman'))
            ->assertOk()
            ->assertSee("Chairman's message is not available yet");
    }
}
