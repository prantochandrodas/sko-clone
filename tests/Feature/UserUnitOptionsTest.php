<?php

namespace Tests\Feature;

use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class UserUnitOptionsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_unit_options_require_user_management_and_assignment_permissions(): void
    {
        $url = route('admin.users.access-units');
        $this->post($url)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->postJson($url)->assertForbidden();
        $this->seed(RolePermissionSeeder::class);
        $actor = User::factory()->create();
        $actor->givePermissionTo(['users.create', 'users.assign-roles']);
        $this->actingAs($actor)->postJson($url)->assertOk();
        $actor->update(['access_scope' => 'selected']);
        $this->postJson($url)->assertForbidden();
    }

    #[TestWith(['division_ids'])]
    #[TestWith(['district_ids'])]
    #[TestWith(['upazila_ids'])]
    #[TestWith(['metropolitan_ids'])]
    public function test_php_filters_units_by_any_selected_area_and_organization(string $field): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $organization = Organization::factory()->create();
        $division = GeographicArea::factory()->create();
        $district = GeographicArea::factory()->create(['type' => 'district', 'parent_id' => $division->id]);
        $upazila = GeographicArea::factory()->create(['type' => 'upazila', 'parent_id' => $district->id]);
        $metro = GeographicArea::factory()->create(['type' => 'metropolitan', 'parent_id' => $division->id]);
        $area = match ($field) {
            'division_ids' => $division, 'district_ids' => $district, 'upazila_ids' => $upazila, 'metropolitan_ids' => $metro
        };
        $unit = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'geographic_area_id' => $field === 'metropolitan_ids' ? $metro->id : $upazila->id, 'name_en' => 'Matching unit']);
        $outsideOrganization = OrganizationUnit::factory()->create(['geographic_area_id' => $unit->geographic_area_id, 'name_en' => 'Other organization unit']);
        $outsideArea = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'geographic_area_id' => GeographicArea::factory(), 'name_en' => 'Other area unit']);

        $this->actingAs($admin)->postJson(route('admin.users.access-units'), ['organization_ids' => [$organization->id], $field => [$area->id], 'unit_ids' => [$unit->id]])->assertOk()
            ->assertSee($unit->code)->assertDontSee($outsideOrganization->code)->assertDontSee($outsideArea->code)
            ->assertViewHas('items', fn ($items): bool => $items->modelKeys() === [$unit->id])->assertViewHas('selectedIds', [$unit->id]);
    }

    public function test_php_prefers_a_selected_specific_area_and_keeps_metropolitan_branches(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $organization = Organization::factory()->create();
        $division = GeographicArea::factory()->create();
        $district = GeographicArea::factory()->create(['type' => 'district', 'parent_id' => $division->id]);
        $upazila = GeographicArea::factory()->create(['type' => 'upazila', 'parent_id' => $district->id]);
        $metro = GeographicArea::factory()->create(['type' => 'metropolitan', 'parent_id' => $division->id]);
        $districtUnit = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'geographic_area_id' => $district->id]);
        $upazilaUnit = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'geographic_area_id' => $upazila->id]);
        $metroUnit = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'geographic_area_id' => $metro->id]);

        $this->actingAs($admin)->postJson(route('admin.users.access-units'), ['organization_ids' => [$organization->id], 'division_ids' => [$division->id], 'district_ids' => [$district->id], 'upazila_ids' => [$upazila->id], 'metropolitan_ids' => [$metro->id]])->assertOk()
            ->assertViewHas('items', fn ($items): bool => $items->modelKeys() === [$upazilaUnit->id, $metroUnit->id]);
    }

    public function test_options_validate_geography_types_and_require_both_filters(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $division = GeographicArea::factory()->create();
        $unit = OrganizationUnit::factory()->create(['geographic_area_id' => $division->id]);

        $this->actingAs($admin)->postJson(route('admin.users.access-units'), ['district_ids' => [$division->id]])->assertUnprocessable()->assertJsonValidationErrors('district_ids.0');
        $this->postJson(route('admin.users.access-units'), ['organization_ids' => [$unit->organization_id]])->assertOk()->assertViewHas('items', fn ($items): bool => $items->isEmpty());
        $this->postJson(route('admin.users.access-units'), ['division_ids' => [$division->id]])->assertOk()->assertViewHas('items', fn ($items): bool => $items->isEmpty());
    }

    public function test_edit_retains_selected_units_without_loading_every_other_unit(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $unit = OrganizationUnit::factory()->create();
        OrganizationUnit::factory()->create();
        $user = User::factory()->withAccess([], [], [$unit->id])->create();

        $this->actingAs($admin)->get(route('admin.users.edit', $user))->assertOk()->assertViewHas('accessGroups', fn ($groups): bool => $groups['units']['items']->modelKeys() === [$unit->id] && $groups['units']['selected'] === [$unit->id]);
    }
}
