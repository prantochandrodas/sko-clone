<?php

namespace Tests\Feature;

use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserDemoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class UserAccessManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_replace(['name' => 'New User', 'name_bn' => 'নতুন ব্যবহারকারী', 'email' => 'new-user@example.test', 'username' => 'new_user', 'password' => '12345', 'password_confirmation' => '12345', 'status' => 'active', 'roles' => ['Viewer'], 'access_scope' => 'all'], $overrides);
    }

    public function test_user_form_renders_bulk_controls_without_loading_all_unit_options(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $unit = OrganizationUnit::factory()->create(['name_en' => 'Unselected unit']);

        $response = $this->actingAs($admin)->get(route('admin.users.create'));

        $response->assertOk()->assertDontSee('Unselected unit')->assertSee(route('admin.users.access-units'), false);
        $this->assertSame(6, substr_count($response->getContent(), 'data-select-all'));
        $response->assertViewHas('accessGroups', fn ($groups): bool => $groups['units']['items']->isEmpty());
    }

    public function test_compact_bulk_submission_preserves_more_than_a_thousand_unit_selections(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $organization = Organization::factory()->create();
        $units = OrganizationUnit::factory()->count(1005)->create(['organization_id' => $organization->id]);

        $this->actingAs($admin)->post(route('admin.users.store'), $this->payload([
            'access_scope' => 'selected',
            'organization_ids' => json_encode([$organization->id], JSON_THROW_ON_ERROR),
            'unit_ids' => json_encode($units->modelKeys(), JSON_THROW_ON_ERROR),
            'selection_modes' => ['organizations' => 'single', 'units' => 'multiple'],
        ]))->assertRedirect()->assertSessionHasNoErrors();

        $user = User::query()->where('username', 'new_user')->firstOrFail();
        $this->assertSame($units->modelKeys(), $user->assignedUnits->modelKeys());
        $this->assertSame([$organization->id], $user->assignedOrganizations->modelKeys());
    }

    public function test_invalid_compact_selection_payload_is_rejected(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');

        $this->actingAs($admin)->post(route('admin.users.store'), $this->payload(['access_scope' => 'selected', 'unit_ids' => '{invalid']))->assertSessionHasErrors('unit_ids');
        $this->assertDatabaseMissing('users', ['username' => 'new_user']);
    }

    #[TestWith(['GET', 'create'])]
    #[TestWith(['POST', 'store'])]
    #[TestWith(['GET', 'edit'])]
    #[TestWith(['PUT', 'update'])]
    public function test_user_actions_require_authentication_and_action_permissions(string $method, string $action): void
    {
        $target = User::factory()->create();
        $url = route('admin.users.'.$action, in_array($action, ['edit', 'update'], true) ? $target : []);
        $this->call($method, $url)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->call($method, $url)->assertForbidden();
    }

    public function test_create_saves_multiple_assignments_roles_and_photo(): void
    {
        Storage::fake('uploads');
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $organizations = Organization::factory()->count(2)->create();
        $areas = GeographicArea::factory()->count(2)->create();
        $units = collect([
            OrganizationUnit::factory()->create(['organization_id' => $organizations[0]->id, 'geographic_area_id' => $areas[0]->id, 'level' => 'division']),
            OrganizationUnit::factory()->create(['organization_id' => $organizations[1]->id, 'geographic_area_id' => $areas[1]->id, 'level' => 'division']),
        ]);

        $this->actingAs($admin)->post(route('admin.users.store'), $this->payload(['roles' => ['Viewer', 'Unit Admin'], 'access_scope' => 'selected', 'selection_modes' => ['organizations' => 'multiple', 'divisions' => 'multiple', 'units' => 'multiple'], 'organization_ids' => $organizations->modelKeys(), 'division_ids' => $areas->modelKeys(), 'unit_ids' => $units->pluck('id')->all(), 'photo' => UploadedFile::fake()->image('photo.png')]))->assertRedirect(route('admin.users.index'))->assertSessionHasNoErrors();

        $user = User::query()->where('username', 'new_user')->firstOrFail();
        $this->assertTrue(Hash::check('12345', $user->password));
        $this->assertTrue($user->hasAllRoles(['Viewer', 'Unit Admin']));
        $this->assertTrue($user->can('dashboard.view'));
        $this->assertFalse($user->hasDirectPermission('units.view'));
        $this->assertTrue($user->can('units.view'));
        $this->assertSame($organizations->modelKeys(), $user->assignedOrganizations->modelKeys());
        $this->assertSame($areas->modelKeys(), $user->assignedAreas->modelKeys());
        $this->assertSame($units->pluck('id')->all(), $user->assignedUnits->modelKeys());
        Storage::disk('uploads')->assertExists(substr($user->photo_path, 8));
        $this->get(route('admin.users.index', ['search' => 'new_user']))->assertOk()->assertSee('New User');
    }

    public function test_edit_replaces_assignments_and_roles_and_keeps_an_empty_password(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $first = Organization::factory()->create();
        $second = Organization::factory()->create();
        $user = User::factory()->withAccess([$first->id])->withRole('Viewer')->create();
        $password = $user->password;
        $this->actingAs($admin)->get(route('admin.users.edit', $user))->assertOk()->assertViewIs('admin.users.edit')->assertSee('name="organization_ids[]"', false);

        $this->put(route('admin.users.update', $user), $this->payload(['email' => $user->email, 'username' => $user->username, 'password' => '', 'password_confirmation' => '', 'roles' => ['Unit Admin'], 'permissions' => [], 'access_scope' => 'selected', 'selection_modes' => ['organizations' => 'single'], 'organization_ids' => [$second->id]]))->assertSessionHasNoErrors()->assertRedirect();

        $user->refresh();
        $this->assertSame($password, $user->password);
        $this->assertSame([$second->id], $user->assignedOrganizations->modelKeys());
        $this->assertTrue($user->hasRole('Unit Admin'));
        $this->assertFalse($user->hasRole('Viewer'));
        $this->assertSame('New User', $user->name);
    }

    public function test_user_forms_show_roles_only_and_reject_direct_permission_assignment(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $user = User::factory()->withRole('Viewer')->create();
        $user->givePermissionTo('units.delete');

        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk()
            ->assertSee('name="roles[]"', false)->assertDontSee('name="permissions[]"', false);
        $this->get(route('admin.users.edit', $user))->assertOk()
            ->assertSee('name="roles[]"', false)->assertDontSee('name="permissions[]"', false);
        $this->post(route('admin.users.store'), $this->payload(['permissions' => ['settings.edit']]))->assertSessionHasErrors('permissions');
        $this->assertDatabaseMissing('users', ['username' => 'new_user']);
        $this->put(route('admin.users.update', $user), $this->payload(['email' => $user->email, 'username' => $user->username, 'password' => '', 'password_confirmation' => '']))->assertSessionHasNoErrors();
        $this->assertTrue($user->fresh()->hasDirectPermission('units.delete'));
    }

    public function test_superadmin_assignment_forces_all_access_and_inherits_all_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $organization = Organization::factory()->create();

        $this->actingAs($admin)->post(route('admin.users.store'), $this->payload(['roles' => ['superadmin'], 'access_scope' => 'selected', 'organization_ids' => [$organization->id]]))->assertSessionHasNoErrors();

        $user = User::query()->where('username', 'new_user')->firstOrFail();
        $this->assertSame('all', $user->access_scope);
        $this->assertCount(0, $user->assignedOrganizations);
        $this->assertTrue($user->can('users.edit'));
        $this->assertTrue($user->can('settings.edit'));
    }

    public function test_invalid_scope_and_unknown_record_ids_are_rejected_without_creating_a_user(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $organizations = Organization::factory()->count(2)->create();
        $outside = OrganizationUnit::factory()->create();
        $this->actingAs($admin)->post(route('admin.users.store'), $this->payload(['access_scope' => 'selected']))->assertSessionHasErrors('access_scope');
        $this->post(route('admin.users.store'), $this->payload(['access_scope' => 'selected', 'selection_modes' => ['organizations' => 'single'], 'organization_ids' => $organizations->modelKeys()]))->assertSessionHasErrors('organization_ids');
        $this->post(route('admin.users.store'), $this->payload(['access_scope' => 'selected', 'organization_ids' => [$organizations[0]->id], 'unit_ids' => [999999]]))->assertSessionHasErrors('unit_ids.0');
        $this->post(route('admin.users.store'), $this->payload(['division_ids' => [999999]]))->assertSessionHasErrors('division_ids.0');
        $this->assertDatabaseMissing('users', ['username' => 'new_user']);
    }

    public function test_creator_cannot_smuggle_role_assignments_or_privileges_they_do_not_have(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $creator = User::factory()->create();
        $creator->givePermissionTo('users.create');
        $this->actingAs($creator)->post(route('admin.users.store'), $this->payload())->assertSessionHasErrors(['roles', 'access_scope']);
        $creator->givePermissionTo('users.assign-roles');
        $this->post(route('admin.users.store'), $this->payload(['roles' => ['superadmin']]))->assertForbidden();
        $this->post(route('admin.users.store'), $this->payload(['roles' => [], 'permissions' => ['settings.edit']]))->assertSessionHasErrors('permissions');
        $this->assertDatabaseMissing('users', ['username' => 'new_user']);
    }

    public function test_record_scope_limits_access_to_exact_selections_and_blocks_other_records(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $organization = Organization::factory()->create();
        $outsideOrganization = Organization::factory()->create();
        $district = GeographicArea::factory()->create(['type' => 'district']);
        $childArea = GeographicArea::factory()->create(['type' => 'upazila', 'parent_id' => $district->id]);
        $outsideArea = GeographicArea::factory()->create(['type' => 'upazila']);
        $root = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'geographic_area_id' => $district->id, 'level' => 'district']);
        $child = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'parent_id' => $root->id, 'geographic_area_id' => $childArea->id, 'level' => 'upazila']);
        $outsideUnit = OrganizationUnit::factory()->create(['organization_id' => $outsideOrganization->id, 'geographic_area_id' => $outsideArea->id]);
        $actor = User::factory()->withAccess([$organization->id], [$district->id], [$root->id])->withRole('Unit Admin')->create();

        $this->actingAs($actor)->get(route('admin.units.index'))->assertOk()->assertViewHas('units', fn ($units): bool => $units->pluck('id')->all() === [$root->id]);
        $this->get(route('admin.geography.index', 'upazila'))->assertOk()->assertViewHas('areas', fn ($areas): bool => $areas->isNotEmpty());
        $this->put(route('admin.units.update', $child), [])->assertNotFound();
        $this->get(route('admin.organizations.show', $outsideOrganization))->assertNotFound();
        $this->put(route('admin.units.update', $outsideUnit), [])->assertNotFound();
        $this->post(route('admin.units.store'), ['organization_id' => $outsideOrganization->id])->assertForbidden();
        $this->get(route('admin.users.create'))->assertForbidden();
        $this->assertSame($outsideOrganization->id, OrganizationUnit::withoutGlobalScope('user-access')->findOrFail($outsideUnit->id)->organization_id);
    }

    public function test_independent_unit_assignment_keeps_linked_metadata_without_granting_related_records(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $organization = Organization::factory()->create();
        $division = GeographicArea::factory()->create();
        $district = GeographicArea::factory()->create(['type' => 'district', 'parent_id' => $division->id]);
        $childArea = GeographicArea::factory()->create(['type' => 'upazila', 'parent_id' => $district->id]);
        $parent = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'level' => 'division', 'geographic_area_id' => $division->id]);
        $root = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'level' => 'district', 'geographic_area_id' => $district->id, 'parent_id' => $parent->id]);
        $child = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'level' => 'upazila', 'geographic_area_id' => $childArea->id, 'parent_id' => $root->id]);
        $actor = User::factory()->withAccess([], [], [$root->id])->withRole('Unit Admin')->create();

        $this->actingAs($actor)->get(route('admin.units.index', ['edit' => $root->id]))->assertOk()->assertViewHas('units', fn ($units): bool => $units->pluck('id')->all() === [$root->id])->assertViewHas('parents', fn ($parents): bool => $parents->contains('id', $parent->id));
        $this->put(route('admin.units.update', $child), [])->assertNotFound();
        $this->put(route('admin.units.update', $root), ['organization_id' => $organization->id, 'geographic_area_id' => $district->id, 'parent_id' => $parent->id, 'name_bn' => $root->name_bn, 'name_en' => 'Edited exact unit', 'code' => $root->code, 'level' => 'district', 'sort_order' => 0, 'status' => 'active'])->assertSessionHasNoErrors();
        $this->assertSame('Edited exact unit', $root->fresh()->name_en);
        $this->get(route('admin.organizations.show', $organization))->assertNotFound();
        $this->get(route('admin.geography.index', 'district'))->assertOk()->assertViewHas('areas', fn ($areas): bool => $areas->isNotEmpty());
    }

    public function test_exact_assignments_cannot_create_implicitly_accessible_children(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $organization = Organization::factory()->create();
        $district = GeographicArea::factory()->create(['type' => 'district']);
        $root = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'geographic_area_id' => $district->id, 'level' => 'district']);
        $actor = User::factory()->withAccess([$organization->id], [$district->id], [$root->id])->withRole('Unit Admin')->create();

        $this->actingAs($actor)->post(route('admin.units.store'), ['organization_id' => $organization->id, 'geographic_area_id' => $district->id, 'parent_id' => $root->id])->assertForbidden();
        $this->post(route('admin.geography.store', 'upazila'), ['parent_id' => $district->id])->assertForbidden();
        $this->assertDatabaseCount('organization_units', 1);
        $this->assertDatabaseCount('geographic_areas', 1);
    }

    public function test_area_and_unit_assignments_can_be_saved_independently(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $district = GeographicArea::factory()->create(['type' => 'district']);
        $childArea = GeographicArea::factory()->create(['type' => 'upazila', 'parent_id' => $district->id]);
        $childUnit = OrganizationUnit::factory()->create(['geographic_area_id' => $childArea->id]);

        $this->actingAs($admin)->post(route('admin.users.store'), $this->payload(['access_scope' => 'selected', 'district_ids' => [$district->id], 'unit_ids' => [$childUnit->id]]))->assertSessionHasNoErrors();
        $user = User::query()->where('username', 'new_user')->firstOrFail();
        $this->assertSame([$district->id], $user->assignedAreas->modelKeys());
        $this->assertSame([$childUnit->id], $user->assignedUnits->modelKeys());
    }

    public function test_all_six_groups_save_independently_with_mixed_single_and_multiple_modes(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $organization = Organization::factory()->create();
        $units = OrganizationUnit::factory()->count(2)->create();
        $divisions = GeographicArea::factory()->count(2)->create();
        $district = GeographicArea::factory()->create(['type' => 'district']);
        $upazilas = GeographicArea::factory()->count(2)->create(['type' => 'upazila']);
        $metro = GeographicArea::factory()->create(['type' => 'metropolitan']);

        $this->actingAs($admin)->post(route('admin.users.store'), $this->payload([
            'access_scope' => 'selected', 'roles' => ['Unit Admin'],
            'selection_modes' => ['organizations' => 'single', 'divisions' => 'multiple', 'districts' => 'single', 'upazilas' => 'multiple', 'metropolitans' => 'single', 'units' => 'multiple'],
            'organization_ids' => [$organization->id], 'division_ids' => $divisions->modelKeys(), 'district_ids' => [$district->id],
            'upazila_ids' => $upazilas->modelKeys(), 'metropolitan_ids' => [$metro->id], 'unit_ids' => $units->modelKeys(),
        ]))->assertSessionHasNoErrors()->assertRedirect();

        $user = User::query()->where('username', 'new_user')->firstOrFail();
        $this->assertSame(['district' => 1, 'division' => 2, 'metropolitan' => 1, 'upazila' => 2], $user->assignedAreas->countBy('type')->sortKeys()->all());
        $this->assertSame([$organization->id], $user->assignedOrganizations->modelKeys());
        $this->assertSame($units->modelKeys(), $user->assignedUnits->modelKeys());
        $this->get(route('admin.users.edit', $user))->assertOk()->assertViewHas('accessGroups', fn ($groups): bool => array_keys($groups) === ['organizations', 'divisions', 'districts', 'upazilas', 'metropolitans', 'units']);
        $this->actingAs($user)->get(route('admin.units.index'))->assertOk()->assertViewHas('units', fn ($page): bool => $page->pluck('id')->all() === $units->modelKeys());
        $this->get(route('admin.organizations.index'))->assertOk()->assertViewHas('organizations', fn ($page): bool => $page->pluck('id')->all() === [$organization->id]);
        $this->get(route('admin.organizations.show', $units[0]->organization_id))->assertNotFound();
        $this->get(route('admin.geography.index', 'division'))->assertOk()->assertViewHas('areas', fn ($page): bool => array_diff($divisions->modelKeys(), $page->pluck('id')->all()) === []);
        $this->get(route('admin.geography.index', 'district'))->assertOk()->assertViewHas('areas', fn ($page): bool => array_diff([$district->id], $page->pluck('id')->all()) === []);
        $this->get(route('admin.geography.index', 'upazila'))->assertOk()->assertViewHas('areas', fn ($page): bool => array_diff($upazilas->modelKeys(), $page->pluck('id')->all()) === []);
        $this->get(route('admin.geography.index', 'metropolitan'))->assertOk()->assertViewHas('areas', fn ($page): bool => array_diff([$metro->id], $page->pluck('id')->all()) === []);
    }

    #[TestWith(['organizations', 'organization_ids', 'organization'])]
    #[TestWith(['divisions', 'division_ids', 'division'])]
    #[TestWith(['districts', 'district_ids', 'district'])]
    #[TestWith(['upazilas', 'upazila_ids', 'upazila'])]
    #[TestWith(['metropolitans', 'metropolitan_ids', 'metropolitan'])]
    #[TestWith(['units', 'unit_ids', 'unit'])]
    public function test_single_selection_is_validated_separately_for_every_group(string $group, string $field, string $type): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $items = match ($type) {
            'organization' => Organization::factory()->count(2)->create(),
            'unit' => OrganizationUnit::factory()->count(2)->create(),
            default => GeographicArea::factory()->count(2)->create(['type' => $type]),
        };

        $this->actingAs($admin)->post(route('admin.users.store'), $this->payload(['access_scope' => 'selected', 'selection_modes' => [$group => 'single'], $field => $items->modelKeys()]))->assertSessionHasErrors($field);
        $this->assertDatabaseMissing('users', ['username' => 'new_user']);
    }

    #[TestWith(['division_ids', 'district'])]
    #[TestWith(['district_ids', 'division'])]
    #[TestWith(['upazila_ids', 'district'])]
    #[TestWith(['metropolitan_ids', 'division'])]
    public function test_geography_picker_rejects_an_id_of_another_type(string $field, string $wrongType): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $area = GeographicArea::factory()->create(['type' => $wrongType]);

        $this->actingAs($admin)->post(route('admin.users.store'), $this->payload(['access_scope' => 'selected', $field => [$area->id]]))->assertSessionHasErrors($field.'.0');
        $this->assertDatabaseMissing('users', ['username' => 'new_user']);
    }

    public function test_organization_assignment_does_not_grant_unselected_units_or_geography(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $unit = OrganizationUnit::factory()->create(['geographic_area_id' => GeographicArea::factory()]);
        $actor = User::factory()->withAccess([$unit->organization_id])->withRole('Unit Admin')->create();

        $this->actingAs($actor)->get(route('admin.organizations.show', $unit->organization_id))->assertOk();
        $this->get(route('admin.units.index'))->assertOk()->assertViewHas('units', fn ($units): bool => $units->isEmpty());
        $this->get(route('admin.geography.index', 'division'))->assertOk()->assertViewHas('areas', fn ($areas): bool => $areas->isEmpty());
        $this->put(route('admin.units.update', $unit), [])->assertNotFound();
    }

    public function test_scope_roots_cannot_be_deleted_while_assigned_to_a_user(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create()->assignRole('superadmin');
        $organization = Organization::factory()->create();
        $area = GeographicArea::factory()->create();
        $unit = OrganizationUnit::factory()->create();
        User::factory()->withAccess([$organization->id], [$area->id], [$unit->id])->create();

        $this->actingAs($admin)->delete(route('admin.organizations.destroy', $organization))->assertSessionHasErrors('access');
        $this->delete(route('admin.geography.destroy', ['division', $area]))->assertSessionHasErrors('access');
        $this->delete(route('admin.units.destroy', $unit))->assertSessionHasErrors('access');
        $this->assertModelExists($organization);
        $this->assertModelExists($area);
        $this->assertModelExists($unit);
    }

    public function test_factory_sample_users_cover_single_multiple_geography_and_unit_access_without_duplicates(): void
    {
        $this->seed(UserDemoSeeder::class);
        $user = User::query()->where('username', 'demo_unit_admin')->firstOrFail();
        $user->update(['name' => 'Custom demo name']);
        $user->assignedAreas()->sync([GeographicArea::query()->where('code', 'DHA')->value('id')]);

        $this->seed(UserDemoSeeder::class);

        $this->assertDatabaseCount('users', 4);
        $this->assertSame('Custom demo name', $user->fresh()->name);
        $this->assertCount(1, User::query()->where('username', 'demo_org_admin')->firstOrFail()->assignedOrganizations);
        $this->assertCount(2, User::query()->where('username', 'demo_multi_org')->firstOrFail()->assignedOrganizations);
        $mixed = User::query()->where('username', 'demo_multi_org')->firstOrFail();
        $this->assertSame(['district' => 2, 'division' => 2, 'metropolitan' => 2, 'upazila' => 2], $mixed->assignedAreas->countBy('type')->sortKeys()->all());
        $this->assertCount(2, $mixed->assignedUnits);
        $this->assertCount(2, User::query()->where('username', 'demo_geography')->firstOrFail()->assignedAreas);
        $this->assertCount(2, $user->assignedUnits);
        $this->assertSame($user->assignedUnits->pluck('geographic_area_id')->sort()->values()->all(), $user->fresh()->assignedAreas->modelKeys());
        $this->assertTrue($user->hasRole('Unit Admin'));
        $this->assertTrue($user->hasDirectPermission('units.delete'));
    }
}
