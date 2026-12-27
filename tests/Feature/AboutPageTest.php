<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use App\Models\WebsiteItem;
use Database\Seeders\AboutPageSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AboutPageTest extends TestCase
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

    public function test_about_page_uses_saved_bilingual_sections_and_hides_inactive_items(): void
    {
        $this->seed(AboutPageSeeder::class);
        $intro = WebsiteItem::where('type', 'about')->where('settings->group', 'intro')->firstOrFail();
        $intro->update(['title_en' => 'Bangladesh Teacher Alliance', 'title_bn' => 'বাংলাদেশ শিক্ষক ঐক্য', 'settings' => ['group' => 'intro', 'body_en' => 'Teacher welfare introduction', 'body_bn' => 'শিক্ষক কল্যাণের পরিচিতি']]);
        WebsiteItem::factory()->create(['type' => 'about', 'title_en' => 'Hidden teacher objective', 'settings' => ['group' => 'objective'], 'is_active' => false]);
        $this->withSession(['locale' => 'en'])->get(route('frontend.about'))->assertOk()->assertSee('Bangladesh Teacher Alliance')->assertSee('Teacher welfare introduction')
            ->assertSee('Main objectives')->assertSee('Future goals')->assertSee('/about#journey', false)->assertDontSee('Hidden teacher objective');
        $this->withSession(['locale' => 'bn'])->get(route('frontend.about'))->assertOk()->assertSee('বাংলাদেশ শিক্ষক ঐক্য')->assertSee('শিক্ষক কল্যাণের পরিচিতি')->assertDontSee('Teacher welfare introduction');
    }

    public function test_editor_can_create_reorder_hide_and_delete_about_sections(): void
    {
        $payload = ['type' => 'about', 'title_bn' => 'শিক্ষক কল্যাণের উদ্দেশ্য', 'title_en' => 'Teacher welfare objective', 'settings' => ['group' => 'objective'], 'sort_order' => 10, 'is_active' => 1];
        $this->actingAs($this->editor())->get(route('admin.website-items.create', ['type' => 'about']))->assertOk()->assertSee('name="settings[group]"', false);
        $this->post(route('admin.website-items.store'), $payload)->assertSessionHasNoErrors();
        $item = WebsiteItem::firstOrFail();
        $this->get(route('admin.website-items.index', ['type' => 'about']))->assertOk()->assertSee('Teacher welfare objective');
        $this->put(route('admin.website-items.update', $item), [...$payload, 'sort_order' => 3, 'is_active' => 0])->assertSessionHasNoErrors();
        $this->assertSame(3, $item->fresh()->sort_order);
        $this->withSession(['locale' => 'en'])->get(route('frontend.about'))->assertDontSee('Teacher welfare objective');
        $this->delete(route('admin.website-items.destroy', $item))->assertRedirect();
        $this->assertDatabaseMissing('website_items', ['id' => $item->id]);
    }

    public function test_uploaded_pdf_is_replaced_and_deleted_through_common_upload_storage(): void
    {
        Storage::fake('uploads');
        $payload = ['type' => 'about', 'title_bn' => 'শিক্ষক নিবন্ধন নির্দেশিকা', 'title_en' => 'Teacher registration guide', 'settings' => ['group' => 'document'], 'sort_order' => 1, 'is_active' => 1];
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), [...$payload, 'document' => UploadedFile::fake()->create('guide.pdf', 1, 'application/pdf')])->assertSessionHasNoErrors();
        $item = WebsiteItem::firstOrFail();
        $old = substr($item->link, 9);
        Storage::disk('uploads')->assertExists($old);
        $this->put(route('admin.website-items.update', $item), [...$payload, 'document' => UploadedFile::fake()->create('new-guide.pdf', 1, 'application/pdf')])->assertSessionHasNoErrors();
        Storage::disk('uploads')->assertMissing($old);
        $path = substr($item->fresh()->link, 9);
        Storage::disk('uploads')->assertExists($path);
        $this->delete(route('admin.website-items.destroy', $item))->assertRedirect();
        Storage::disk('uploads')->assertMissing($path);
    }

    public function test_about_uses_the_same_live_statistics_as_homepage(): void
    {
        Member::factory()->count(2)->create(['status' => 'active']);
        WebsiteItem::factory()->create(['type' => 'statistic', 'title_en' => 'Active teacher members', 'settings' => ['source' => 'members']]);
        $this->assertSame(2, $this->get(route('home'))->viewData('statistics')->first()->display_value);
        $this->assertSame(2, $this->get(route('frontend.about'))->viewData('statistics')->first()->display_value);
    }

    public function test_invalid_sections_uploads_and_unauthorized_changes_are_rejected(): void
    {
        $payload = ['type' => 'about', 'title_bn' => 'শিক্ষক কল্যাণ', 'title_en' => 'Teacher welfare', 'settings' => ['group' => 'unknown'], 'sort_order' => 1, 'is_active' => 1];
        $this->actingAs(User::factory()->create())->post(route('admin.website-items.store'), $payload)->assertForbidden();
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), $payload)->assertSessionHasErrors('settings.group');
        $this->post(route('admin.website-items.store'), [...$payload, 'settings' => ['group' => 'document'], 'document' => UploadedFile::fake()->create('unsafe.txt', 1, 'text/plain')])->assertSessionHasErrors('document');
        $this->post(route('admin.website-items.store'), [...$payload, 'settings' => ['group' => 'sidebar'], 'link' => 'javascript:alert(1)'])->assertSessionHasErrors('link');
    }

    public function test_about_seeder_preserves_edited_records(): void
    {
        $this->seed(AboutPageSeeder::class);
        $this->assertDatabaseCount('website_items', 27);
        $item = WebsiteItem::firstOrFail();
        $item->update(['title_en' => 'Edited teacher About title', 'is_active' => false]);
        $this->seed(AboutPageSeeder::class);
        $this->assertDatabaseCount('website_items', 27);
        $this->assertSame('Edited teacher About title', $item->fresh()->title_en);
        $this->assertFalse($item->fresh()->is_active);
    }
}
