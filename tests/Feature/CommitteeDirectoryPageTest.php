<?php

namespace Tests\Feature;

use App\Models\Committee;
use App\Models\CommitteeType;
use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\BangladeshGeographySeeder;
use Database\Seeders\CommitteeSeeder;
use Database\Seeders\CommitteeTypeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CommitteeDirectoryPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function editor(): User
    {
        $user = User::factory()->create();

        foreach (['view', 'create', 'edit', 'delete'] as $action) {
            $user->givePermissionTo(Permission::findOrCreate('committees.'.$action, 'web'));
        }

        return $user;
    }

    public function test_committee_directory_renders_cleanly_when_empty(): void
    {
        $this->seed(TranslationSeeder::class);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.committee-directory'))
            ->assertOk()
            ->assertSee('Approved Committee List')
            ->assertSee('No committees found')
            ->assertDontSee('Committee Gallery')
            ->assertDontSee('কমিটি গ্যালারি');
    }

    public function test_committee_directory_renders_dynamic_committees_filters_statuses_and_pagination(): void
    {
        $this->seed([
            OrganizationSeeder::class,
            BangladeshGeographySeeder::class,
            CommitteeTypeSeeder::class,
            CommitteeSeeder::class,
            TranslationSeeder::class,
        ]);

        $districtType = CommitteeType::where('name_en', 'District committee')->firstOrFail();
        $dhaka = GeographicArea::withoutGlobalScope('user-access')
            ->where('type', 'district')
            ->where('name_en', 'Dhaka')
            ->firstOrFail();
        $bta = Organization::withoutGlobalScope('user-access')
            ->where('acronym', 'BTA')
            ->firstOrFail();

        $inactiveCommittee = Committee::create([
            'organization_id' => $bta->id,
            'committee_type_id' => $districtType->id,
            'division_id' => $dhaka->parent_id,
            'district_id' => $dhaka->id,
            'name_bn' => 'অপ্রকাশিত গোপন কমিটি',
            'name_en' => 'Hidden Inactive Committee',
            'slug' => 'hidden-inactive-committee',
            'tenure_bn' => '২০২৫ - ২০২৮',
            'tenure_en' => '2025 - 2028',
            'start_date' => '2025-01-01',
            'end_date' => '2028-12-31',
            'committee_status' => 'current',
            'sort_order' => 999,
            'is_active' => false,
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.committee-directory', ['per_page' => 10]))
            ->assertOk()
            ->assertViewHas('committees', fn ($rows): bool => $rows->perPage() === 10 && $rows->total() === 29)
            ->assertSee('class="app-pagination"', false)
            ->assertSee('District committee')
            ->assertDontSee($inactiveCommittee->name_en)
            ->assertDontSee('কমিটি গ্যালারি');

        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.committee-directory', [
                'type' => $districtType->id,
                'organization' => $bta->id,
                'district' => $dhaka->id,
                'year' => 2021,
                'status' => 'expired',
                'search' => 'BTA',
            ]))
            ->assertOk()
            ->assertViewHas('committees', fn ($rows): bool => $rows->count() === 1 && $rows->first()->slug === 'bta-dhaka-district-committee-2019-2021')
            ->assertSee('BTA ঢাকা জেলা কমিটি (২০১৯-২০২১)')
            ->assertSee('মেয়াদোত্তীর্ণ');

        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.committee-directory', ['scope' => 'former_expired']))
            ->assertOk()
            ->assertViewHas('committees', fn ($rows): bool => $rows->every(fn (Committee $c): bool => in_array($c->committee_status, ['former', 'expired'], true)));

        $target = Committee::where('slug', 'bta-dhaka-district-committee-2019-2021')->firstOrFail();

        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.committee-details', $target))
            ->assertOk()
            ->assertSee($target->name_bn)
            ->assertSee($bta->name_bn)
            ->assertSee($dhaka->name_bn);
    }

    public function test_admin_can_create_edit_and_delete_committee_with_division_district_and_term(): void
    {
        $this->seed([
            OrganizationSeeder::class,
            BangladeshGeographySeeder::class,
            CommitteeTypeSeeder::class,
            TranslationSeeder::class,
        ]);

        $editor = $this->editor();
        $bsta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BSTA')->firstOrFail();
        $districtType = CommitteeType::where('name_en', 'District committee')->firstOrFail();

        $dhakaDivision = GeographicArea::withoutGlobalScope('user-access')
            ->where('type', 'division')
            ->where('name_en', 'Dhaka')
            ->firstOrFail();
        $chattogramDistrict = GeographicArea::withoutGlobalScope('user-access')
            ->where('type', 'district')
            ->where('name_en', 'Chattogram')
            ->firstOrFail();
        $gazipurDistrict = GeographicArea::withoutGlobalScope('user-access')
            ->where('type', 'district')
            ->where('name_en', 'Gazipur')
            ->firstOrFail();

        $this->actingAs($editor)
            ->post(route('admin.committees.store'), [
                'organization_id' => $bsta->id,
                'committee_type_id' => $districtType->id,
                'division_id' => $dhakaDivision->id,
                'district_id' => $chattogramDistrict->id,
                'name_bn' => 'ভুল জেলার কমিটি',
                'name_en' => 'Mismatched District Committee',
                'committee_status' => 'current',
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertSessionHasErrors('district_id');

        $this->actingAs($editor)
            ->post(route('admin.committees.store'), [
                'organization_id' => $bsta->id,
                'committee_type_id' => $districtType->id,
                'division_id' => $dhakaDivision->id,
                'district_id' => $gazipurDistrict->id,
                'name_bn' => 'গাজীপুর জেলা শিক্ষক কমিটি ২০২৬',
                'name_en' => 'Gazipur District Teachers Committee 2026',
                'start_date' => '2026-01-01',
                'end_date' => '2028-12-31',
                'committee_status' => 'current',
                'reference_no' => 'BSTA/GAZ/2026/09',
                'sort_order' => 5,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.committees.index'));

        $committee = Committee::where('name_en', 'Gazipur District Teachers Committee 2026')->firstOrFail();
        $this->assertSame($dhakaDivision->id, $committee->division_id);
        $this->assertSame($gazipurDistrict->id, $committee->district_id);
        $this->assertSame('2026 - 2028', $committee->tenure_en);
        $this->assertSame('২০২৬ - ২০২৮', $committee->tenure_bn);
        $this->assertSame('current', $committee->committee_status);

        $this->actingAs($editor)
            ->put(route('admin.committees.update', $committee), [
                'organization_id' => $bsta->id,
                'committee_type_id' => $districtType->id,
                'division_id' => $dhakaDivision->id,
                'district_id' => $gazipurDistrict->id,
                'name_bn' => 'গাজীপুর জেলা শিক্ষক কমিটি (মেয়াদোত্তীর্ণ)',
                'name_en' => 'Gazipur District Teachers Committee Expired',
                'tenure_bn' => '২০২২ - ২০২৪',
                'tenure_en' => '2022 - 2024',
                'start_date' => '2022-01-01',
                'end_date' => '2024-12-31',
                'committee_status' => 'expired',
                'sort_order' => 6,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.committees.index'));

        $this->assertSame('expired', $committee->fresh()->committee_status);
        $this->assertSame('2024-12-31', $committee->fresh()->end_date->toDateString());

        $this->actingAs($editor)
            ->delete(route('admin.committees.destroy', $committee))
            ->assertRedirect(route('admin.committees.index'));

        $this->assertDatabaseMissing('committees', ['id' => $committee->id]);
    }

    public function test_unauthorized_user_cannot_manage_committees(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.committees.index'))
            ->assertForbidden();
    }

    public function test_former_committees_leadership_and_org_details_are_organization_scoped(): void
    {
        Storage::fake('uploads');
        $this->seed([
            OrganizationSeeder::class,
            BangladeshGeographySeeder::class,
            CommitteeTypeSeeder::class,
            CommitteeSeeder::class,
            TranslationSeeder::class,
        ]);

        $editor = $this->editor();
        foreach (['view', 'create', 'edit', 'delete'] as $action) {
            $editor->givePermissionTo(Permission::findOrCreate('website.'.$action, 'web'));
        }

        $bsta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BSTA')->firstOrFail();
        $bta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BTA')->firstOrFail();

        $this->actingAs($editor)
            ->post(route('admin.website-items.store'), [
                'type' => 'leader',
                'title_bn' => 'বিটিএ নেতা',
                'title_en' => 'BTA Leader Alpha',
                'subtitle_bn' => 'সভাপতি',
                'subtitle_en' => 'President',
                'image' => UploadedFile::fake()->image('leader-bta.jpg', 300, 300),
                'settings' => ['organization_id' => $bta->id],
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.website-items.index', ['type' => 'leader']));

        $this->actingAs($editor)
            ->post(route('admin.website-items.store'), [
                'type' => 'leader',
                'title_bn' => 'বিএসটিএ নেতা',
                'title_en' => 'BSTA Leader Beta',
                'subtitle_bn' => 'মহাসচিব',
                'subtitle_en' => 'Secretary',
                'image' => UploadedFile::fake()->image('leader-bsta.jpg', 300, 300),
                'settings' => ['organization_id' => $bsta->id],
                'sort_order' => 2,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.website-items.index', ['type' => 'leader']));

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.leadership', ['organization' => $bta->id]))
            ->assertOk()
            ->assertSee('BTA Leader Alpha')
            ->assertDontSee('BSTA Leader Beta');

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.org-details', $bta))
            ->assertOk()
            ->assertSee('BTA Leader Alpha')
            ->assertDontSee('BSTA Leader Beta')
            ->assertSee(route('frontend.committee-directory', ['organization' => $bta->id]), false)
            ->assertSee(route('frontend.former-committees', ['organization' => $bta->id]), false)
            ->assertSee(route('frontend.leadership', ['organization' => $bta->id]), false)
            ->assertSee(route('frontend.central-instructions', ['organization' => $bta->id]), false);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.former-committees', ['organization' => $bta->id]))
            ->assertOk()
            ->assertSee('BTA Dhaka District Committee (2019-2021)')
            ->assertDontSee('BSTA Chattogram District Committee (2017-2019)');
    }
}
