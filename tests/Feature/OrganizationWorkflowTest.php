<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\User;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class OrganizationWorkflowTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['GET', 'index', 'organizations.view'])]
    #[TestWith(['GET', 'show', 'organizations.view'])]
    #[TestWith(['GET', 'create', 'organizations.create'])]
    #[TestWith(['POST', 'store', 'organizations.create'])]
    #[TestWith(['GET', 'edit', 'organizations.edit'])]
    #[TestWith(['PUT', 'update', 'organizations.edit'])]
    #[TestWith(['DELETE', 'destroy', 'organizations.delete'])]
    #[TestWith(['GET', 'activation', 'organizations.status'])]
    #[TestWith(['PATCH', 'status', 'organizations.status'])]
    public function test_organization_actions_require_their_own_permission(string $method, string $action, string $permission): void
    {
        $organization = Organization::factory()->create(['status' => 'pending']);
        $bound = in_array($action, ['show', 'edit', 'update', 'destroy', 'status'], true);
        $url = route('admin.organizations.'.$action, $bound ? $organization : []);
        $this->call($method, $url)->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->actingAs($user)->call($method, $url)->assertForbidden();
        $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        $payload = ['name_bn' => 'নতুন সংগঠন', 'name_en' => 'Updated organization', 'acronym' => 'TEST', 'code' => 'ORG-WORKFLOW', 'type' => 'associate', 'status' => 'active', 'reason' => 'Verified'];
        $response = $this->actingAs($user)->call($method, $url, $payload);
        if ($method === 'GET') {
            $response->assertOk();
        } else {
            $response->assertRedirect()->assertSessionHasNoErrors();
        }
        if (in_array($action, ['store', 'update'], true)) {
            $this->assertDatabaseHas('organizations', ['code' => 'ORG-WORKFLOW', 'status' => 'pending']);
        }
        if ($action === 'destroy') {
            $this->assertModelMissing($organization);
        }
        if ($action === 'status') {
            $this->assertSame('active', $organization->fresh()->status);
        }
    }

    public function test_create_and_edit_only_users_return_to_accessible_forms(): void
    {
        $creator = User::factory()->create();
        $creator->givePermissionTo(Permission::findOrCreate('organizations.create', 'web'));
        $payload = ['name_bn' => 'সংগঠন', 'name_en' => 'Created organization', 'acronym' => 'NEW', 'code' => 'ORG-NEW', 'type' => 'associate'];
        $this->actingAs($creator)->post(route('admin.organizations.store'), $payload)->assertRedirect(route('admin.organizations.create'));
        $organization = Organization::where('code', 'ORG-NEW')->firstOrFail();
        $editor = User::factory()->create();
        $editor->givePermissionTo(Permission::findOrCreate('organizations.edit', 'web'));
        $this->actingAs($editor)->put(route('admin.organizations.update', $organization), array_replace($payload, ['name_en' => 'Edited organization']))->assertRedirect(route('admin.organizations.edit', $organization));
        $this->get(route('admin.organizations.edit', $organization))->assertOk()->assertSee('Edited organization');
    }

    public function test_activation_selects_saved_records_and_tracks_real_changes_only(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('organizations.status', 'web'));
        $organization = Organization::factory()->create(['status' => 'pending']);
        $this->actingAs($user)->get(route('admin.organizations.activation'))->assertOk()
            ->assertViewHas('selected', fn ($selected) => $selected->is($organization))->assertSee('data-activation-organization', false);
        $this->patch(route('admin.organizations.status', $organization), ['status' => 'active', 'reason' => 'Approved'])->assertRedirect(route('admin.organizations.activation', ['selected' => $organization->id]));
        $organization->refresh();
        $this->assertSame('active', $organization->status);
        $this->assertSame('pending', $organization->status_history[0]['from']);
        $this->assertSame($user->id, $organization->status_history[0]['user_id']);
        $this->patch(route('admin.organizations.status', $organization), ['status' => 'active'])->assertSessionHasNoErrors();
        $this->assertCount(1, $organization->fresh()->status_history);
        $this->patch(route('admin.organizations.status', $organization), ['status' => 'invalid'])->assertSessionHasErrors('status')->assertRedirect(route('admin.organizations.activation', ['selected' => $organization->id]));
        $this->assertSame('active', $organization->fresh()->status);
    }

    public function test_deleting_organizations_removes_unused_records_but_protects_linked_units(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('organizations.delete', 'web'));
        $unused = Organization::factory()->create();
        $linked = Organization::factory()->create();
        OrganizationUnit::factory()->create(['organization_id' => $linked->id]);
        $this->actingAs($user)->delete(route('admin.organizations.destroy', $unused))->assertRedirect();
        $this->assertModelMissing($unused);
        $this->delete(route('admin.organizations.destroy', $linked))->assertSessionHasErrors('organization');
        $this->assertModelExists($linked);
    }

    public function test_dedicated_organization_seeder_is_repeatable_and_preserves_changes(): void
    {
        $this->seed(OrganizationSeeder::class);
        $this->assertDatabaseCount('organizations', 5);
        $organization = Organization::where('code', 'ORG-0001')->firstOrFail();
        $organization->update(['name_en' => 'Custom organization name', 'status' => 'suspended']);
        $this->seed(OrganizationSeeder::class);
        $this->assertDatabaseCount('organizations', 5);
        $this->assertSame('Custom organization name', $organization->fresh()->name_en);
        $this->assertSame('suspended', $organization->fresh()->status);
        $this->assertDatabaseHas('organizations', ['code' => 'ORG-0004', 'status' => 'pending']);
    }

    public function test_superadmin_receives_every_organization_permission_from_seeder(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create()->assignRole('superadmin');
        foreach (['view', 'create', 'edit', 'delete', 'status'] as $action) {
            $this->assertTrue($user->can('organizations.'.$action));
        }
    }
}
