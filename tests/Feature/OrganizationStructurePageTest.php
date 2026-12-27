<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\User;
use App\Models\WebsiteItem;
use Database\Seeders\OrganizationStructurePageSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class OrganizationStructurePageTest extends TestCase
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

    public function test_all_structure_tabs_use_bilingual_saved_content(): void
    {
        $this->seed(OrganizationStructurePageSeeder::class);
        $this->withSession(['locale' => 'en'])->get(route('frontend.org-structure'))->assertOk()->assertSee('Organizational structure')
            ->assertSee('Member registration and verification')->assertSee('Democratic process')->assertSee('General secretary')->assertSee('Defined term')
            ->assertSee('data-panel="policy"', false)->assertSee('data-panel="terms"', false)->assertSee('/js/org-structure.js', false);
        $this->withSession(['locale' => 'bn'])->get(route('frontend.org-structure'))->assertOk()->assertSee('সাংগঠনিক কাঠামো')->assertSee('গণতান্ত্রিক প্রক্রিয়া')->assertDontSee('General secretary');
    }

    public function test_public_chart_and_counts_only_include_published_active_organizations_and_active_units(): void
    {
        $this->seed(OrganizationStructurePageSeeder::class);
        $published = Organization::factory()->create(['name_bn' => 'ঢাকা শিক্ষক ঐক্য', 'name_en' => 'Dhaka Teacher Alliance', 'status' => 'active', 'show_on_website' => true]);
        $hidden = Organization::factory()->create(['name_bn' => 'অপ্রকাশিত শিক্ষক ঐক্য', 'name_en' => 'Unpublished Teacher Alliance', 'status' => 'active', 'show_on_website' => false]);
        $inactive = Organization::factory()->create(['name_bn' => 'নিষ্ক্রিয় শিক্ষক ঐক্য', 'name_en' => 'Inactive Teacher Alliance', 'status' => 'inactive', 'show_on_website' => true]);
        foreach (['central', 'division', 'district', 'upazila', 'thana', 'unit'] as $level) {
            OrganizationUnit::factory()->create(['organization_id' => $published->id, 'level' => $level, 'name_bn' => 'ঢাকা শিক্ষক কমিটি', 'name_en' => 'Dhaka Teacher Committee']);
        }
        foreach ([[$published, 'inactive'], [$hidden, 'active'], [$inactive, 'active']] as [$organization,$status]) {
            OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'level' => 'district', 'status' => $status, 'name_bn' => 'শিক্ষক কমিটি', 'name_en' => 'Teacher Committee']);
        }
        $response = $this->withSession(['locale' => 'en'])->get(route('frontend.org-structure'))->assertOk()->assertSee('Dhaka Teacher Alliance')->assertDontSee('Unpublished Teacher Alliance')->assertDontSee('Inactive Teacher Alliance');
        $counts = $response->viewData('counts');
        $this->assertSame(1, $counts['organizations']);
        $this->assertSame(1, $counts['district']);
        $this->assertSame(2, $counts['upazila']);
        $this->assertSame(6, $counts['total']);
        $this->actingAs(User::factory()->create(['access_scope' => 'selected']), 'web')->withSession(['locale' => 'en'])->get(route('frontend.org-structure'))->assertSee('Dhaka Teacher Alliance');
    }

    #[TestWith(['level'])]
    #[TestWith(['policy-step'])]
    #[TestWith(['role'])]
    #[TestWith(['rule'])]
    #[TestWith(['cta'])]
    public function test_editor_can_manage_structure_sections(string $group): void
    {
        $payload = ['type' => 'org-structure', 'title_bn' => 'শিক্ষক কমিটির বিবরণ', 'title_en' => 'Teacher committee information', 'sort_order' => 1, 'is_active' => 1, 'link' => '/leadership', 'settings' => ['group' => $group, 'level' => 'district', 'body_bn' => 'শিক্ষক কল্যাণ কার্যক্রম', 'body_en' => 'Teacher welfare activities', 'parent_bn' => 'বিভাগীয় কমিটি', 'parent_en' => 'Divisional committee']];
        $this->actingAs($this->editor())->get(route('admin.website-items.create', ['type' => 'org-structure']))->assertOk()->assertSee('name="settings[group]"', false);
        $this->post(route('admin.website-items.store'), $payload)->assertSessionHasNoErrors();
        $item = WebsiteItem::firstOrFail();
        $this->get(route('admin.website-items.index', ['type' => 'org-structure']))->assertOk()->assertSee('Teacher committee information');
        $this->get(route('admin.website-items.edit', $item))->assertOk();
        $this->put(route('admin.website-items.update', $item), [...$payload, 'is_active' => 0])->assertSessionHasNoErrors();
        $this->withSession(['locale' => 'en'])->get(route('frontend.org-structure'))->assertDontSee('Teacher committee information');
        $this->delete(route('admin.website-items.destroy', $item))->assertRedirect();
        $this->assertDatabaseMissing('website_items', ['id' => $item->id]);
    }

    public function test_structure_pdf_uploads_use_common_storage_and_are_removed_on_delete(): void
    {
        Storage::fake('uploads');
        $payload = ['type' => 'org-structure', 'title_bn' => 'শিক্ষক সংগঠনের কাঠামো', 'title_en' => 'Teacher organization structure PDF', 'sort_order' => 1, 'is_active' => 1, 'settings' => ['group' => 'document'], 'document' => UploadedFile::fake()->create('structure.pdf', 1, 'application/pdf')];
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), $payload)->assertSessionHasNoErrors();
        $item = WebsiteItem::firstOrFail();
        Storage::disk('uploads')->assertExists(substr($item->link, 9));
        $this->withSession(['locale' => 'en'])->get(route('frontend.org-structure'))->assertOk()->assertSee($item->link, false);
        $this->delete(route('admin.website-items.destroy', $item))->assertRedirect();
        Storage::disk('uploads')->assertMissing(substr($item->link, 9));
    }

    public function test_structure_sections_require_permissions_and_a_valid_count_source(): void
    {
        $payload = ['type' => 'org-structure', 'title_bn' => 'শিক্ষক কমিটি', 'title_en' => 'Teacher committee', 'sort_order' => 1, 'is_active' => 1, 'settings' => ['group' => 'level', 'level' => 'invalid']];
        $this->actingAs(User::factory()->create())->post(route('admin.website-items.store'), $payload)->assertForbidden();
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), $payload)->assertSessionHasErrors('settings.level');
        $this->post(route('admin.website-items.store'), [...$payload, 'settings' => ['group' => 'invalid']])->assertSessionHasErrors('settings.group');
    }

    public function test_structure_seeder_preserves_edited_content(): void
    {
        $this->seed(OrganizationStructurePageSeeder::class);
        $this->assertDatabaseCount('website_items', 38);
        $item = WebsiteItem::firstOrFail();
        $item->update(['title_en' => 'Edited teacher structure']);
        $this->seed(OrganizationStructurePageSeeder::class);
        $this->assertDatabaseCount('website_items', 38);
        $this->assertSame('Edited teacher structure', $item->fresh()->title_en);
    }
}
