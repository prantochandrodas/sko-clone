<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use App\Models\WebsiteItem;
use Database\Seeders\WebsiteItemSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class WebsiteContentTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_homepage_shows_published_active_organizations_with_localized_names_and_logos(): void
    {
        Organization::factory()->create(['name_bn' => 'ঢাকা শিক্ষক কল্যাণ সংগঠন', 'name_en' => 'Dhaka Teacher Welfare Alliance', 'status' => 'active', 'show_on_website' => true, 'logo_path' => 'uploads/organizations/logos/teacher-welfare.png']);
        Organization::factory()->create(['name_bn' => 'শিক্ষা কর্মচারী ঐক্য', 'name_en' => 'Education Employee Unity', 'status' => 'active', 'show_on_website' => true, 'logo_path' => null]);
        Organization::factory()->create(['name_bn' => 'অপ্রকাশিত শিক্ষক সংগঠন', 'name_en' => 'Unpublished Teacher Alliance', 'status' => 'active', 'show_on_website' => false]);
        Organization::factory()->create(['name_bn' => 'নিষ্ক্রিয় শিক্ষক সংগঠন', 'name_en' => 'Inactive Teacher Alliance', 'status' => 'inactive', 'show_on_website' => true]);

        $this->withSession(['locale' => 'en'])->get(route('home'))->assertOk()
            ->assertSee('Dhaka Teacher Welfare Alliance')->assertSee('Education Employee Unity')
            ->assertSee('uploads/organizations/logos/teacher-welfare.png', false)
            ->assertDontSee('Unpublished Teacher Alliance')->assertDontSee('Inactive Teacher Alliance');
        $this->withSession(['locale' => 'bn'])->get(route('home'))->assertOk()
            ->assertSee('ঢাকা শিক্ষক কল্যাণ সংগঠন')->assertSee('শিক্ষা কর্মচারী ঐক্য')
            ->assertDontSee('Dhaka Teacher Welfare Alliance');

        $this->actingAs(User::factory()->create(['access_scope' => 'selected']), 'web')
            ->withSession(['locale' => 'en'])->get(route('home'))->assertOk()->assertSee('Dhaka Teacher Welfare Alliance');
    }

    public function test_homepage_hides_the_organization_carousel_when_none_are_published(): void
    {
        $this->get(route('home'))->assertOk()->assertDontSee('id="partnerTrack"', false);
    }

    public function test_icon_grid_loads_both_the_filter_script_and_stylesheet(): void
    {
        $response = $this->actingAs($this->editor())->get(route('admin.website-items.create', ['type' => 'shortcut']))->assertOk();
        $this->assertSame(1, substr_count($response->getContent(), '/assets/admin/icon-picker.js'));
        $this->assertSame(1, substr_count($response->getContent(), '/assets/admin/icon-picker.css'));
    }

    #[TestWith(['solid', 'fa-microchip'])]
    #[TestWith(['regular', 'fa-address-book'])]
    #[TestWith(['brands', 'fa-github'])]
    public function test_selected_icon_style_is_saved_and_rendered_on_the_homepage(string $style, string $icon): void
    {
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), [...$this->payload(), 'icon' => $style.':'.$icon])->assertSessionHasNoErrors();
        $item = WebsiteItem::firstOrFail();
        $this->assertSame($icon, $item->icon);
        $this->assertSame($style, $item->settings['icon_style']);
        $this->get(route('home'))->assertOk()->assertSee('class="fa-'.$style.' '.$icon.'"', false);
        $this->get(route('admin.website-items.edit', $item))->assertOk()->assertSee('value="'.$style.':'.$icon.'" checked', false);
    }

    public function test_unavailable_icon_style_cannot_be_submitted(): void
    {
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), [...$this->payload(), 'icon' => 'regular:fa-github'])->assertSessionHasErrors('icon');
        $this->assertDatabaseCount('website_items', 0);
    }

    private function editor(array $actions = ['view', 'create', 'edit', 'delete']): User
    {
        $user = User::factory()->create();
        foreach ($actions as $action) {
            $user->givePermissionTo(Permission::findOrCreate('website.'.$action, 'web'));
        }
        foreach (array_keys(WebsiteItem::TYPES) as $type) {
            $user->givePermissionTo(Permission::findOrCreate(WebsiteItem::viewPermission($type), 'web'));
        }

        return $user;
    }

    private function payload(): array
    {
        return ['type' => 'shortcut', 'title_bn' => 'শিক্ষক কল্যাণ', 'title_en' => 'Teacher welfare', 'subtitle_bn' => 'সদস্য সহায়তা', 'subtitle_en' => 'Member support', 'link' => '/contact', 'icon' => 'fa-headset', 'sort_order' => 4, 'is_active' => 1];
    }

    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('banner.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='));
    }

    public function test_homepage_renders_only_active_content_in_order_and_selected_language(): void
    {
        WebsiteItem::factory()->create(['title_en' => 'Later teacher support', 'sort_order' => 9]);
        WebsiteItem::factory()->create(['title_en' => 'First teacher support', 'sort_order' => 1]);
        WebsiteItem::factory()->create(['title_en' => 'Hidden welfare', 'is_active' => false]);
        WebsiteItem::factory()->create(['type' => 'banner', 'image_path' => 'assets/frontend/sko/assets/images/hero-01.png', 'title_en' => 'Teacher unity banner', 'settings' => ['button_en' => 'Apply for membership', 'secondary_en' => 'Contact teachers', 'secondary_link' => '/contact'], 'link' => '/registration']);

        $this->withSession(['locale' => 'en'])->get(route('home'))->assertOk()
            ->assertSeeInOrder(['First teacher support', 'Later teacher support'])->assertDontSee('Hidden welfare')
            ->assertSee('Teacher unity banner')->assertSee('Apply for membership')->assertSee('Contact teachers');
        $this->withSession(['locale' => 'bn'])->get(route('home'))->assertSee('শিক্ষক কল্যাণ সহায়তা')->assertDontSee('Teacher unity banner');
    }

    public function test_authorized_editor_can_create_edit_and_delete_shortcuts(): void
    {
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), $this->payload())->assertSessionHasNoErrors();
        $item = WebsiteItem::firstOrFail();
        $this->get(route('admin.website-items.index', ['type' => 'shortcut']))->assertOk()->assertSee('Teacher welfare');
        $this->get(route('admin.website-items.edit', $item))->assertOk()->assertSee('name="is_active"', false);
        $this->put(route('admin.website-items.update', $item), [...$this->payload(), 'title_en' => 'Updated welfare', 'is_active' => 0])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('website_items', ['id' => $item->id, 'title_en' => 'Updated welfare', 'is_active' => false]);
        $this->delete(route('admin.website-items.destroy', $item))->assertRedirect();
        $this->assertDatabaseMissing('website_items', ['id' => $item->id]);
    }

    public function test_banner_upload_replace_and_delete_manage_only_uploaded_files(): void
    {
        Storage::fake('uploads');
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), [...$this->payload(), 'type' => 'banner', 'image' => $this->image()])->assertSessionHasNoErrors();
        $item = WebsiteItem::firstOrFail();
        $old = substr($item->image_path, 8);
        Storage::disk('uploads')->assertExists($old);
        $this->put(route('admin.website-items.update', $item), [...$this->payload(), 'type' => 'banner'])->assertSessionHasNoErrors();
        $this->assertSame('uploads/'.$old, $item->fresh()->image_path);
        $this->put(route('admin.website-items.update', $item), [...$this->payload(), 'type' => 'banner', 'image' => $this->image()])->assertSessionHasNoErrors();
        Storage::disk('uploads')->assertMissing($old);
        $new = substr($item->fresh()->image_path, 8);
        $this->delete(route('admin.website-items.destroy', $item))->assertRedirect();
        Storage::disk('uploads')->assertMissing($new);
    }

    #[TestWith(['javascript:alert(1)'])]
    #[TestWith(['//untrusted.example.test'])]
    #[TestWith(['/\\untrusted.example.test'])]
    public function test_unsafe_links_are_rejected(string $link): void
    {
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), [...$this->payload(), 'link' => $link])->assertSessionHasErrors('link');
        $this->assertDatabaseCount('website_items', 0);
    }

    public function test_new_banners_require_an_image_and_both_languages(): void
    {
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), ['type' => 'banner', 'is_active' => 1, 'sort_order' => 0])
            ->assertSessionHasErrors(['image', 'title_bn', 'title_en']);
    }

    public function test_guests_and_users_without_permissions_cannot_manage_content(): void
    {
        $item = WebsiteItem::factory()->create();
        $this->get(route('admin.website-items.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.website-items.index'))->assertForbidden();
        $this->post(route('admin.website-items.store'), $this->payload())->assertForbidden();
        $this->put(route('admin.website-items.update', $item), $this->payload())->assertForbidden();
        $this->delete(route('admin.website-items.destroy', $item))->assertForbidden();
        $this->actingAs($this->editor(['view']))->get(route('admin.website-items.index'))->assertOk()->assertDontSee(route('admin.website-items.create'), false);
        $this->post(route('admin.website-items.store'), $this->payload())->assertForbidden();
    }

    public function test_seed_content_is_not_overwritten_after_editing_or_reordering(): void
    {
        $this->seed(WebsiteItemSeeder::class);
        $this->assertDatabaseCount('website_items', 8);
        $item = WebsiteItem::where('type', 'banner')->firstOrFail();
        $item->update(['title_en' => 'Edited teacher alliance', 'sort_order' => 99, 'is_active' => false]);
        $this->seed(WebsiteItemSeeder::class);
        $this->assertDatabaseCount('website_items', 8);
        $this->assertSame('Edited teacher alliance', $item->fresh()->title_en);
        $this->assertFalse($item->fresh()->is_active);
    }
}
