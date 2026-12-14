<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\OrganizationType;
use App\Models\User;
use Database\Seeders\OrganizationTypeSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class OrganizationTypeTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['GET', 'index', 'organization-types.view'])]
    #[TestWith(['GET', 'create', 'organization-types.create'])]
    #[TestWith(['POST', 'store', 'organization-types.create'])]
    #[TestWith(['GET', 'edit', 'organization-types.edit'])]
    #[TestWith(['PUT', 'update', 'organization-types.edit'])]
    #[TestWith(['DELETE', 'destroy', 'organization-types.delete'])]
    public function test_each_action_requires_its_specific_permission(string $method, string $action, string $permission): void
    {
        $type = OrganizationType::factory()->create();
        $url = route('admin.organization-types.'.$action, in_array($action, ['edit', 'update', 'destroy'], true) ? $type : []);
        $this->call($method, $url)->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->actingAs($user)->call($method, $url)->assertForbidden();
        $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        $data = ['name_bn' => 'শিক্ষক সংগঠন', 'name_en' => 'Teachers organization', 'code' => 'teachers'];
        $response = $this->actingAs($user)->call($method, $url, $data);
        if ($method === 'GET') {
            $response->assertOk();
        } else {
            $response->assertRedirect()->assertSessionHasNoErrors();
        }
        if ($action === 'store' || $action === 'update') {
            $this->assertDatabaseHas('organization_types', ['code' => 'teachers', 'name_en' => 'Teachers organization']);
        }
        if ($action === 'destroy') {
            $this->assertModelMissing($type);
        }
    }

    public function test_editing_a_type_updates_linked_organizations_and_prevents_deleting_it(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create()->assignRole('superadmin');
        $type = OrganizationType::factory()->create(['code' => 'teachers']);
        $organization = Organization::factory()->create(['type' => 'teachers']);
        $this->actingAs($user)->put(route('admin.organization-types.update', $type), ['name_bn' => 'নতুন ধরন', 'name_en' => 'Renamed type', 'code' => 'renamed'])->assertSessionHasNoErrors()->assertRedirect(route('admin.organization-types.index'));
        $this->assertSame('renamed', $organization->fresh()->type);
        $this->assertSame('Renamed type', $organization->fresh()->organizationType->name_en);
        $this->delete(route('admin.organization-types.destroy', $type))->assertSessionHasErrors('organization_type');
        $this->assertModelExists($type);
    }

    public function test_custom_types_are_available_in_organization_forms_and_filters(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create()->assignRole('superadmin');
        $type = OrganizationType::factory()->create(['code' => 'specialist', 'name_en' => 'Specialist organization']);
        $organization = Organization::factory()->create(['type' => 'specialist', 'name_en' => 'Specialist teachers']);
        $this->actingAs($user)->get(route('admin.organizations.create'))->assertOk()->assertSee('value="specialist"', false);
        $this->get(route('admin.organizations.edit', $organization))->assertOk()->assertSee('value="specialist"', false);
        $this->get(route('admin.organizations.index', ['type' => 'specialist']))->assertOk()->assertSee('Specialist teachers');
        $payload = ['name_bn' => 'নতুন সংগঠন', 'name_en' => 'New organization', 'acronym' => 'NEW', 'code' => 'ORG-NEW', 'type' => 'specialist'];
        $this->post(route('admin.organizations.store'), $payload)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('organizations', ['code' => 'ORG-NEW', 'type' => 'specialist']);
        $this->post(route('admin.organizations.store'), array_replace($payload, ['code' => 'ORG-BAD', 'type' => 'unknown']))->assertSessionHasErrors('type');
    }

    public function test_duplicate_and_invalid_codes_and_missing_bilingual_names_are_rejected(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('organization-types.create', 'web'));
        $this->actingAs($user)->post(route('admin.organization-types.store'), ['code' => 'associate', 'name_bn' => 'নাম', 'name_en' => 'Name'])->assertSessionHasErrors('code');
        $this->post(route('admin.organization-types.store'), ['code' => 'Invalid code', 'name_bn' => '', 'name_en' => ''])->assertSessionHasErrors(['code', 'name_bn', 'name_en']);
    }

    public function test_list_search_and_menu_permissions_follow_the_current_request(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create()->assignRole('superadmin');
        OrganizationType::factory()->create(['name_en' => 'Unique teacher type']);
        $this->actingAs($user)->get(route('admin.organization-types.index', ['search' => 'Unique']))->assertOk()->assertSee('Unique teacher type')->assertDontSee('Associate organization</td>', false)
            ->assertSee('aria-controls="org" aria-expanded="true"', false);
        $this->get(route('admin.organization-types.create'))->assertOk()->assertSee('aria-current="page"', false);
        $viewer = User::factory()->create();
        $viewer->givePermissionTo(Permission::findByName('organization-types.view', 'web'));
        $this->actingAs($viewer)->get(route('admin.organization-types.index'))->assertOk()->assertDontSee(route('admin.organization-types.create'), false);
    }

    public function test_default_type_seeding_preserves_edits_and_superadmin_gets_all_type_permissions(): void
    {
        $type = OrganizationType::where('code', 'associate')->firstOrFail();
        $type->update(['name_en' => 'Custom associate name']);
        $this->seed([OrganizationTypeSeeder::class, PermissionSeeder::class]);
        $this->assertSame('Custom associate name', $type->fresh()->name_en);
        $user = User::factory()->create()->assignRole('superadmin');
        foreach (['view', 'create', 'edit', 'delete'] as $action) {
            $this->assertTrue($user->can('organization-types.'.$action));
        }
    }

    public function test_list_contains_create_and_prefilled_edit_modal_controls(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create()->assignRole('superadmin');
        $type = OrganizationType::factory()->create(['name_en' => '<img src=x onerror=alert(1)>']);

        $this->actingAs($user)->get(route('admin.organization-types.index'))->assertOk()
            ->assertSee('id="organizationTypeModal"', false)
            ->assertSee('data-type-create', false)
            ->assertSee('data-type-update-url="'.route('admin.organization-types.update', $type).'"', false)
            ->assertSee('data-auto-open="false"', false)
            ->assertSee('/assets/admin/organization-types.js', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    public function test_failed_create_reopens_the_modal_with_submitted_values(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('organization-types.create', 'web'));
        OrganizationType::factory()->create(['name_en' => 'Private type record']);

        $this->actingAs($user)->post(route('admin.organization-types.store'), ['code' => 'associate', 'name_bn' => 'শিক্ষক', 'name_en' => 'Submitted teacher type'])
            ->assertRedirect(route('admin.organization-types.create'))->assertSessionHasErrors('code');
        $this->get(route('admin.organization-types.create'))->assertOk()
            ->assertViewIs('admin.organization-types.index')
            ->assertSee('data-auto-open="true"', false)
            ->assertSee('value="Submitted teacher type"', false)
            ->assertDontSee('Private type record');
    }

    public function test_failed_edit_reopens_the_correct_modal_without_exposing_the_list(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('organization-types.edit', 'web'));
        $type = OrganizationType::factory()->create();
        OrganizationType::factory()->create(['name_en' => 'Private type record']);

        $this->actingAs($user)->put(route('admin.organization-types.update', $type), ['code' => 'associate', 'name_bn' => 'সংশোধিত', 'name_en' => 'Submitted edited name'])
            ->assertRedirect(route('admin.organization-types.edit', $type))->assertSessionHasErrors('code');
        $this->get(route('admin.organization-types.edit', $type))->assertOk()
            ->assertSee('data-auto-open="true"', false)
            ->assertSee('action="'.route('admin.organization-types.update', $type).'"', false)
            ->assertSee('value="Submitted edited name"', false)
            ->assertDontSee('Private type record');
    }
}
