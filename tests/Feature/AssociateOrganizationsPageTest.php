<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Organization;
use App\Models\OrganizationType;
use App\Models\OrganizationUnit;
use App\Models\User;
use App\Models\WebsiteItem;
use Database\Seeders\AssociateOrganizationsPageSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AssociateOrganizationsPageTest extends TestCase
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

    public function test_associate_orgs_lists_published_active_organizations_with_php_filters_and_pagination(): void
    {
        $this->seed([AssociateOrganizationsPageSeeder::class, TranslationSeeder::class]);
        $associate = OrganizationType::firstOrCreate(['code' => 'associate'], ['name_bn' => 'সহযোগী সংগঠন', 'name_en' => 'Associate organization']);
        $professional = OrganizationType::firstOrCreate(['code' => 'professional'], ['name_bn' => 'পেশাজীবী সংগঠন', 'name_en' => 'Professional organization']);

        $published = Organization::factory()->create([
            'name_bn' => 'বাংলাদেশ কলেজ শিক্ষক সমিতি',
            'name_en' => 'Bangladesh College Teachers Association',
            'acronym' => 'BCTA',
            'type' => $associate->code,
            'status' => 'active',
            'show_on_website' => true,
        ]);
        Organization::factory()->create([
            'name_bn' => 'বাংলাদেশ মাদ্রাসা শিক্ষক সমিতি',
            'name_en' => 'Bangladesh Madrasa Teachers Association',
            'acronym' => 'BMTS',
            'type' => $professional->code,
            'status' => 'active',
            'show_on_website' => true,
        ]);
        Organization::factory()->create([
            'name_en' => 'Unpublished Teacher Group',
            'type' => $associate->code,
            'status' => 'active',
            'show_on_website' => false,
        ]);
        Organization::factory()->create([
            'name_en' => 'Pending Teacher Group',
            'type' => $associate->code,
            'status' => 'pending',
            'show_on_website' => true,
        ]);

        Member::factory()->count(2)->create(['organization_id' => $published->id, 'status' => 'active']);
        OrganizationUnit::factory()->create(['organization_id' => $published->id, 'level' => 'district', 'status' => 'active']);
        Organization::factory()->count(10)->create(['type' => $associate->code, 'status' => 'active', 'show_on_website' => true]);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.associate-orgs', ['per_page' => 10]))
            ->assertOk()
            ->assertViewHas('organizations', fn ($rows) => $rows->perPage() === 10 && $rows->total() === 12)
            ->assertSee('class="app-pagination"', false)
            ->assertSee('Bangladesh College Teachers Association')
            ->assertSee('Bangladesh Madrasa Teachers Association')
            ->assertDontSee('Unpublished Teacher Group')
            ->assertDontSee('Pending Teacher Group');

        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.associate-orgs', ['search' => 'BCTA', 'type' => 'associate']))
            ->assertOk()
            ->assertSee('বাংলাদেশ কলেজ শিক্ষক সমিতি')
            ->assertDontSee('বাংলাদেশ মাদ্রাসা শিক্ষক সমিতি');
    }

    public function test_org_details_displays_organization_stats_committees_and_blocks_unpublished_orgs(): void
    {
        $this->seed([AssociateOrganizationsPageSeeder::class, TranslationSeeder::class]);
        $type = OrganizationType::firstOrCreate(['code' => 'associate'], ['name_bn' => 'সহযোগী সংগঠন', 'name_en' => 'Associate organization']);

        $organization = Organization::factory()->create([
            'name_bn' => 'বাংলাদেশ শিক্ষক সমিতি',
            'name_en' => 'Bangladesh Teachers Association',
            'acronym' => 'BTA',
            'type' => $type->code,
            'description_bn' => 'শিক্ষক কল্যাণ ও পেশাগত মর্যাদা রক্ষায় নিয়োজিত সংগঠন।',
            'description_en' => 'Dedicated to teacher welfare and professional dignity.',
            'email' => 'contact@bta.example.test',
            'phone' => '01711000000',
            'status' => 'active',
            'show_on_website' => true,
        ]);
        $hidden = Organization::factory()->create([
            'type' => $type->code,
            'status' => 'inactive',
            'show_on_website' => true,
        ]);

        Member::factory()->count(3)->create(['organization_id' => $organization->id, 'status' => 'active']);
        OrganizationUnit::factory()->count(11)->create(['organization_id' => $organization->id, 'level' => 'district', 'status' => 'active']);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.org-details', [$organization, 'per_page' => 10]))
            ->assertOk()
            ->assertViewHas('units', fn ($units) => $units->perPage() === 10 && $units->total() === 11)
            ->assertSee('Bangladesh Teachers Association')
            ->assertSee('Dedicated to teacher welfare and professional dignity.')
            ->assertSee('contact@bta.example.test')
            ->assertSee('class="app-pagination"', false);

        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.org-details'))
            ->assertOk()
            ->assertSee('বাংলাদেশ শিক্ষক সমিতি');

        $this->get(route('frontend.org-details', $hidden))->assertNotFound();
    }

    public function test_associate_orgs_and_org_details_render_gracefully_when_empty(): void
    {
        $this->withSession(['locale' => 'en'])->get(route('frontend.associate-orgs'))->assertOk()->assertSee('No organizations found');
        $this->withSession(['locale' => 'en'])->get(route('frontend.org-details'))->assertOk()->assertSee('No organizations found');
    }

    public function test_editor_can_manage_associate_orgs_cms_sections_and_documents(): void
    {
        Storage::fake('uploads');
        $editor = $this->editor();

        $this->actingAs($editor)
            ->get(route('admin.website-items.create', ['type' => 'associate-orgs']))
            ->assertOk()
            ->assertSee('name="settings[group]"', false);

        $objectivePayload = [
            'type' => 'associate-orgs',
            'title_bn' => 'শিক্ষকদের পেশাগত অধিকার সংরক্ষণ',
            'title_en' => 'Protecting teachers professional rights',
            'settings' => ['group' => 'objective'],
            'sort_order' => 5,
            'is_active' => 1,
        ];

        $this->post(route('admin.website-items.store'), $objectivePayload)->assertSessionHasNoErrors();
        $item = WebsiteItem::firstOrFail();

        $this->get(route('admin.website-items.index', ['type' => 'associate-orgs']))
            ->assertOk()
            ->assertSee('Protecting teachers professional rights')
            ->assertSee('class="app-pagination"', false);

        $this->put(route('admin.website-items.update', $item), [...$objectivePayload, 'is_active' => 0])
            ->assertSessionHasNoErrors();
        $this->delete(route('admin.website-items.destroy', $item))->assertRedirect();

        $this->post(route('admin.website-items.store'), [
            'type' => 'associate-orgs',
            'title_bn' => 'বার্ষিক প্রতিবেদন ২০২৬',
            'title_en' => 'Annual report 2026',
            'settings' => ['group' => 'document'],
            'document' => UploadedFile::fake()->create('annual-report.pdf', 1, 'application/pdf'),
            'sort_order' => 10,
            'is_active' => 1,
        ])->assertSessionHasNoErrors();

        $document = WebsiteItem::firstOrFail();
        Storage::disk('uploads')->assertExists(substr($document->link, 9));
        $this->delete(route('admin.website-items.destroy', $document))->assertRedirect();
        Storage::disk('uploads')->assertMissing(substr($document->link, 9));
    }

    public function test_associate_orgs_seeder_is_idempotent_and_preserves_edits(): void
    {
        $this->seed(AssociateOrganizationsPageSeeder::class);
        $count = WebsiteItem::where('type', 'associate-orgs')->count();
        $this->assertSame(17, $count);

        $hero = WebsiteItem::where('type', 'associate-orgs')->where('settings->group', 'hero')->firstOrFail();
        $hero->update(['title_en' => 'Edited Associate Orgs Hero', 'is_active' => false]);

        $this->seed(AssociateOrganizationsPageSeeder::class);
        $this->assertSame($count, WebsiteItem::where('type', 'associate-orgs')->count());
        $this->assertSame('Edited Associate Orgs Hero', $hero->fresh()->title_en);
        $this->assertFalse($hero->fresh()->is_active);
    }
}
