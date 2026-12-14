<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AdminActionPermissionTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    #[TestWith(['GET', '/admin/settings', 'settings.view'])]
    #[TestWith(['GET', '/admin/settings/edit', 'settings.edit'])]
    #[TestWith(['PUT', '/admin/settings', 'settings.edit'])]
    #[TestWith(['GET', '/admin/dashboard', 'dashboard.view'])]
    #[TestWith(['GET', '/admin/users', 'users.view'])]
    #[TestWith(['GET', '/admin/users/create', 'users.create'])]
    #[TestWith(['GET', '/admin/roles', 'roles.view'])]
    #[TestWith(['GET', '/admin/roles/create', 'roles.create'])]
    #[TestWith(['POST', '/admin/roles', 'roles.create'])]
    #[TestWith(['GET', '/admin/roles/{role}/edit', 'roles.edit'])]
    #[TestWith(['PUT', '/admin/roles/{role}', 'roles.edit'])]
    #[TestWith(['PATCH', '/admin/roles/{role}', 'roles.edit'])]
    #[TestWith(['DELETE', '/admin/roles/{role}', 'roles.delete'])]
    #[TestWith(['GET', '/admin/permissions', 'permissions.view'])]
    #[TestWith(['GET', '/admin/permissions/{permission}/edit', 'permissions.edit'])]
    #[TestWith(['PUT', '/admin/permissions/{permission}', 'permissions.edit'])]
    #[TestWith(['PATCH', '/admin/permissions/{permission}', 'permissions.edit'])]
    #[TestWith(['DELETE', '/admin/permissions/{permission}', 'permissions.delete'])]
    #[TestWith(['GET', '/admin/user-roles', 'users.assign-roles'])]
    #[TestWith(['PUT', '/admin/user-roles/{user}', 'users.assign-roles'])]
    public function test_each_admin_action_requires_its_specific_permission(string $method, string $path, string $requiredPermission): void
    {
        $this->seed(PermissionSeeder::class);
        $role = Role::create(['name' => 'Fixture Role', 'guard_name' => 'web']);
        $permission = Permission::create(['name' => 'test.permission', 'guard_name' => 'web']);
        $target = User::factory()->create();
        $unauthorized = User::factory()->create();
        $unauthorized->givePermissionTo($requiredPermission === 'dashboard.view' ? 'users.view' : 'dashboard.view');
        $authorized = User::factory()->create();
        $authorized->givePermissionTo($requiredPermission);
        $path = str_replace(['{role}', '{permission}', '{user}'], [$role->id, $permission->id, $target->id], $path);
        $payload = ['name' => 'test.updated', 'permissions' => [], 'roles' => []];

        $this->actingAs($unauthorized)->call($method, $path, $payload)->assertForbidden();
        $response = $this->actingAs($authorized)->call($method, $path, $payload);

        $response->assertStatus($method === 'GET' ? 200 : 302);
    }

    public function test_permission_list_has_no_manual_creation_form_or_endpoint(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');

        $this->actingAs($admin)->get(route('admin.permissions.index'))->assertOk()
            ->assertDontSee('name="name"', false)
            ->assertDontSee('নতুন Permission তৈরি');
        $this->post('/admin/permissions', ['name' => 'unauthorized.create'])->assertStatus(405);
        $this->get('/admin/permissions/create')->assertStatus(405);
        $this->assertDatabaseMissing('permissions', ['name' => 'unauthorized.create']);
    }

    public function test_read_only_role_users_do_not_see_write_action_controls(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create();
        $user->givePermissionTo('roles.view');
        $role = Role::create(['name' => 'Reader', 'guard_name' => 'web']);

        $this->actingAs($user)->get(route('admin.roles.index'))->assertOk()
            ->assertDontSee(route('admin.roles.create'), false)
            ->assertDontSee(route('admin.roles.edit', $role), false)
            ->assertDontSee('action="'.route('admin.roles.destroy', $role).'"', false);
    }

    public function test_legacy_manage_assignments_are_migrated_to_individual_actions(): void
    {
        $rolesManage = Permission::create(['name' => 'roles.manage', 'guard_name' => 'web']);
        $permissionsManage = Permission::create(['name' => 'permissions.manage', 'guard_name' => 'web']);
        $role = Role::create(['name' => 'Existing Manager', 'guard_name' => 'web']);
        $role->givePermissionTo([$rolesManage, $permissionsManage]);
        $member = User::factory()->create();
        $member->assignRole($role);
        $direct = User::factory()->create();
        $direct->givePermissionTo([$rolesManage, $permissionsManage]);

        $this->seed(PermissionSeeder::class);
        $this->seed(PermissionSeeder::class);

        foreach (['roles.view', 'roles.create', 'roles.edit', 'roles.delete', 'permissions.view', 'permissions.edit', 'permissions.delete'] as $action) {
            $this->assertTrue($member->fresh()->can($action));
            $this->assertTrue($direct->fresh()->can($action));
        }
        $this->assertDatabaseMissing('permissions', ['name' => 'roles.manage', 'guard_name' => 'web']);
        $this->assertDatabaseMissing('permissions', ['name' => 'permissions.manage', 'guard_name' => 'web']);
        $this->assertDatabaseCount('permissions', 58);
    }
}
