<?php

namespace Tests\Feature;

use App\Models\Committee;
use App\Models\CommitteeLevel;
use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\BangladeshGeographySeeder;
use Database\Seeders\CommitteeLevelSeeder;
use Database\Seeders\OrganizationCommitteeGeneratorSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class OrganizationCommitteeGeneratorTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function seedBase(): void
    {
        $this->seed([
            OrganizationSeeder::class,
            BangladeshGeographySeeder::class,
            CommitteeLevelSeeder::class,
            TranslationSeeder::class,
        ]);
    }

    private function userWithPermissions(array $permissions): User
    {
        $user = User::factory()->create();
        foreach ($permissions as $permission) {
            $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        }

        return $user;
    }

    public function test_generate_committee_button_creates_central_district_and_upazila_committees_with_null_optional_fields(): void
    {
        $this->seedBase();
        $user = $this->userWithPermissions(['organizations.view', 'committees.create', 'committees.view']);
        $bsta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BSTA')->firstOrFail();

        $districtCount = GeographicArea::withoutGlobalScope('user-access')->where('type', 'district')->where('status', 'active')->count();
        $upazilaCount = GeographicArea::withoutGlobalScope('user-access')->where('type', 'upazila')->where('status', 'active')->count();
        $expectedTotal = 1 + $districtCount + $upazilaCount;

        $this->actingAs($user)
            ->get(route('admin.organizations.index'))
            ->assertOk()
            ->assertSee('Generate Committee')
            ->assertSee(route('admin.organizations.generate-committees', $bsta), false);

        $this->actingAs($user)
            ->post(route('admin.organizations.generate-committees', $bsta))
            ->assertRedirect();

        $this->assertSame($expectedTotal, Committee::query()->where('organization_id', $bsta->id)->count());
        $this->assertSame(0, Committee::query()->where('organization_id', '!=', $bsta->id)->count());

        $centralLevel = CommitteeLevel::where('code', 'central')->firstOrFail();
        $districtLevel = CommitteeLevel::where('code', 'district')->firstOrFail();
        $upazilaLevel = CommitteeLevel::where('code', 'upazila')->firstOrFail();

        $this->assertSame(1, Committee::query()->where('organization_id', $bsta->id)->where('committee_level_id', $centralLevel->id)->count());
        $this->assertSame($districtCount, Committee::query()->where('organization_id', $bsta->id)->where('committee_level_id', $districtLevel->id)->count());
        $this->assertSame($upazilaCount, Committee::query()->where('organization_id', $bsta->id)->where('committee_level_id', $upazilaLevel->id)->count());

        $centralCommittee = Committee::query()
            ->where('organization_id', $bsta->id)
            ->where('committee_level_id', $centralLevel->id)
            ->firstOrFail();

        $this->assertSame('কেন্দ্রীয় কমিটি', $centralCommittee->name_bn);
        $this->assertSame('Central Committee', $centralCommittee->name_en);
        $this->assertSame('কেন্দ্রীয় কমিটি ('.$bsta->name_bn.')', $centralCommittee->displayNameWithOrganization('bn'));
        $this->assertSame('Central Committee ('.$bsta->name_en.')', $centralCommittee->displayNameWithOrganization('en'));
        $this->assertSame('pending', $centralCommittee->approval_status);
        $this->assertFalse($centralCommittee->is_active);
        $this->assertSame('current', $centralCommittee->committee_status);

        $this->actingAs($user)
            ->get(route('admin.committees.index'))
            ->assertOk()
            ->assertSee('কেন্দ্রীয় কমিটি ('.$bsta->name_bn.')')
            ->assertSee('Central Committee ('.$bsta->name_en.')');

        foreach ([
            'committee_type_id',
            'division_id',
            'district_id',
            'upazila_id',
            'metropolitan_id',
            'slug',
            'tenure_bn',
            'tenure_en',
            'start_date',
            'end_date',
            'approval_no',
            'approved_by',
            'approved_at',
            'approval_note',
            'reference_no',
            'description_bn',
            'description_en',
            'office_address',
            'contact_phone',
            'contact_email',
            'contact_website',
        ] as $nullableColumn) {
            $this->assertNull($centralCommittee->{$nullableColumn}, "Expected [{$nullableColumn}] to be null.");
        }

        // Idempotency: clicking again creates zero duplicates
        $this->actingAs($user)
            ->post(route('admin.organizations.generate-committees', $bsta))
            ->assertRedirect();

        $this->assertSame($expectedTotal, Committee::query()->where('organization_id', $bsta->id)->count());
    }

    public function test_user_without_committees_create_permission_cannot_generate_committees(): void
    {
        $this->seedBase();
        $user = $this->userWithPermissions(['organizations.view']);
        $bsta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BSTA')->firstOrFail();

        $this->actingAs($user)
            ->post(route('admin.organizations.generate-committees', $bsta))
            ->assertForbidden();

        $this->assertSame(0, Committee::query()->count());
    }

    public function test_seeder_generates_committees_for_all_organizations(): void
    {
        $this->seedBase();

        $orgCount = Organization::withoutGlobalScope('user-access')->count();
        $districtCount = GeographicArea::withoutGlobalScope('user-access')->where('type', 'district')->where('status', 'active')->count();
        $upazilaCount = GeographicArea::withoutGlobalScope('user-access')->where('type', 'upazila')->where('status', 'active')->count();
        $expectedPerOrg = 1 + $districtCount + $upazilaCount;

        $this->seed(OrganizationCommitteeGeneratorSeeder::class);
        $this->assertSame($orgCount * $expectedPerOrg, Committee::query()->count());

        // Re-running seeder does not create duplicates
        $this->seed(OrganizationCommitteeGeneratorSeeder::class);
        $this->assertSame($orgCount * $expectedPerOrg, Committee::query()->count());
    }
}
