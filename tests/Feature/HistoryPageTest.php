<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use App\Models\WebsiteItem;
use Database\Seeders\HistoryPageSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class HistoryPageTest extends TestCase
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

    public function test_history_page_displays_saved_content_in_both_languages(): void
    {
        $this->seed(HistoryPageSeeder::class);
        $this->withSession(['locale' => 'en'])->get(route('frontend.history'))->assertOk()->assertSee('History and achievements')->assertSee('Organizational development')->assertSee('Digital transformation')
            ->assertSee('Policy research and proposals')->assertSee('Welfare support and services for members')->assertSee('Teacher employee assembly')
            ->assertSee('/assets/frontend/sko/js/history.js', false)->assertDontSee('images.unsplash.com', false);
        $this->withSession(['locale' => 'bn'])->get(route('frontend.history'))->assertOk()->assertSee('ইতিহাস ও অর্জন')->assertSee('সংগঠন বিস্তার')->assertDontSee('Digital transformation');
    }

    public function test_only_active_records_are_shown_in_saved_order(): void
    {
        WebsiteItem::factory()->create(['type' => 'history', 'title_en' => 'Later teacher milestone', 'settings' => ['group' => 'timeline'], 'sort_order' => 20]);
        WebsiteItem::factory()->create(['type' => 'history', 'title_en' => 'First teacher milestone', 'settings' => ['group' => 'timeline'], 'sort_order' => 1]);
        WebsiteItem::factory()->create(['type' => 'history', 'title_en' => 'Hidden teacher achievement', 'settings' => ['group' => 'achievement'], 'is_active' => false]);
        $this->withSession(['locale' => 'en'])->get(route('frontend.history'))->assertOk()->assertSeeInOrder(['First teacher milestone', 'Later teacher milestone'])->assertDontSee('Hidden teacher achievement');
    }

    #[TestWith(['hero'])]
    #[TestWith(['timeline'])]
    #[TestWith(['achievement'])]
    #[TestWith(['special'])]
    public function test_editor_can_create_edit_hide_and_delete_each_history_section(string $section): void
    {
        $payload = ['type' => 'history', 'title_bn' => 'শিক্ষক কল্যাণের অগ্রগতি', 'title_en' => 'Teacher welfare progress', 'subtitle_bn' => '২০২৬', 'subtitle_en' => '2026', 'sort_order' => 1, 'is_active' => 1, 'icon' => 'regular:fa-file-lines', 'settings' => ['group' => $section, 'body_bn' => 'শিক্ষক কর্মচারীদের কল্যাণ কার্যক্রম', 'body_en' => 'Teacher employee welfare activities']];
        $this->actingAs($this->editor())->get(route('admin.website-items.create', ['type' => 'history']))->assertOk()->assertSee('name="settings[group]"', false);
        $this->post(route('admin.website-items.store'), $payload)->assertSessionHasNoErrors();
        $item = WebsiteItem::firstOrFail();
        $this->get(route('admin.website-items.index', ['type' => 'history']))->assertOk()->assertSee('Teacher welfare progress');
        $this->get(route('admin.website-items.edit', $item))->assertOk();
        $this->put(route('admin.website-items.update', $item), [...$payload, 'is_active' => 0])->assertSessionHasNoErrors();
        $this->withSession(['locale' => 'en'])->get(route('frontend.history'))->assertDontSee('Teacher welfare progress');
        $this->delete(route('admin.website-items.destroy', $item))->assertRedirect();
        $this->assertDatabaseMissing('website_items', ['id' => $item->id]);
    }

    public function test_history_photo_requires_an_image_and_uploads_are_deleted_with_the_record(): void
    {
        Storage::fake('uploads');
        $payload = ['type' => 'history', 'title_bn' => 'শিক্ষক সভা', 'title_en' => 'Teacher assembly', 'sort_order' => 1, 'is_active' => 1, 'settings' => ['group' => 'photo']];
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), $payload)->assertSessionHasErrors('image');
        $image = UploadedFile::fake()->createWithContent('assembly.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='));
        $this->post(route('admin.website-items.store'), [...$payload, 'image' => $image])->assertSessionHasNoErrors();
        $item = WebsiteItem::firstOrFail();
        Storage::disk('uploads')->assertExists(substr($item->image_path, 8));
        $this->withSession(['locale' => 'en'])->get(route('frontend.history'))->assertOk()->assertSee($item->image_path, false)->assertSee('Teacher assembly');
        $this->delete(route('admin.website-items.destroy', $item))->assertRedirect();
        Storage::disk('uploads')->assertMissing(substr($item->image_path, 8));
    }

    public function test_history_uses_shared_live_statistics(): void
    {
        Member::factory()->count(2)->create(['status' => 'active']);
        WebsiteItem::factory()->create(['type' => 'statistic', 'title_en' => 'Active teacher members', 'settings' => ['source' => 'members']]);
        $this->assertSame(2, $this->get(route('frontend.history'))->viewData('statistics')->first()->display_value);
    }

    public function test_permissions_and_section_validation_protect_history_content(): void
    {
        $payload = ['type' => 'history', 'title_bn' => 'শিক্ষক কল্যাণ', 'title_en' => 'Teacher welfare', 'sort_order' => 1, 'is_active' => 1, 'settings' => ['group' => 'invalid']];
        $this->actingAs(User::factory()->create())->post(route('admin.website-items.store'), $payload)->assertForbidden();
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), $payload)->assertSessionHasErrors('settings.group');
    }

    public function test_history_seeder_preserves_user_edits(): void
    {
        $this->seed(HistoryPageSeeder::class);
        $this->assertDatabaseCount('website_items', 17);
        $item = WebsiteItem::firstOrFail();
        $item->update(['title_en' => 'Edited teacher history', 'is_active' => false]);
        $this->seed(HistoryPageSeeder::class);
        $this->assertDatabaseCount('website_items', 17);
        $this->assertSame('Edited teacher history', $item->fresh()->title_en);
        $this->assertFalse($item->fresh()->is_active);
    }
}
