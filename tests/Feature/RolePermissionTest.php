<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    #[TestWith(['/admin/roles'])]
    #[TestWith(['/admin/permissions'])]
    #[TestWith(['/admin/user-roles'])]
    public function test_guests_cannot_access_management_pages(string $path): void
    {
        $this->get($path)->assertRedirect(route('login'));
    }

    #[TestWith(['/admin/roles'])]
    #[TestWith(['/admin/permissions'])]
    #[TestWith(['/admin/user-roles'])]
    public function test_users_without_permissions_cannot_access_management_pages(string $path): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get($path)->assertForbidden();
    }

    public function test_authorized_users_can_view_management_pages_and_links(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');

        $this->actingAs($admin)->get('/admin/roles')->assertOk()->assertSee('Role Management')->assertSee(route('admin.permissions.index'), false);
        $this->get('/admin/permissions')->assertOk()->assertSee('Permission Management');
        $this->get('/admin/user-roles')->assertOk()->assertSee($admin->email);
    }

    public function test_role_manager_can_create_a_role_with_permissions(): void
    {
        $permission = Permission::create(['name' => 'custom-members.view', 'guard_name' => 'web']);
        $manager = User::factory()->create();
        $manager->givePermissionTo(Permission::create(['name' => 'roles.create', 'guard_name' => 'web']));

        $response = $this->actingAs($manager)->post('/admin/roles', [
            'name' => 'Member Reader',
            'permissions' => [$permission->name],
            'guard_name' => 'api',
        ]);

        $response->assertRedirect(route('admin.roles.index'));
        $this->assertDatabaseHas('roles', ['name' => 'Member Reader', 'guard_name' => 'web']);
        $role = Role::findByName('Member Reader', 'web');
        $this->assertDatabaseHas('role_has_permissions', ['role_id' => $role->id, 'permission_id' => $permission->id]);
    }

    public function test_role_manager_can_update_role_and_replace_permissions(): void
    {
        $manager = User::factory()->create();
        $manager->givePermissionTo(Permission::create(['name' => 'roles.edit', 'guard_name' => 'web']));
        $first = Permission::create(['name' => 'custom-members.view', 'guard_name' => 'web']);
        $second = Permission::create(['name' => 'members.edit', 'guard_name' => 'web']);
        $role = Role::create(['name' => 'Reader', 'guard_name' => 'web']);
        $role->givePermissionTo($first);

        $response = $this->actingAs($manager)->put(route('admin.roles.update', $role), [
            'name' => 'Editor', 'permissions' => [$second->name],
        ]);

        $response->assertRedirect(route('admin.roles.index'));
        $this->assertDatabaseHas('roles', ['id' => $role->id, 'name' => 'Editor']);
        $this->assertDatabaseHas('role_has_permissions', ['role_id' => $role->id, 'permission_id' => $second->id]);
        $this->assertDatabaseMissing('role_has_permissions', ['role_id' => $role->id, 'permission_id' => $first->id]);
    }

    public function test_role_permissions_can_be_cleared(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');
        $role = Role::findByName('Viewer', 'web');

        $this->actingAs($admin)->put(route('admin.roles.update', $role), ['name' => 'Viewer'])->assertRedirect(route('admin.roles.index'));

        $this->assertDatabaseMissing('role_has_permissions', ['role_id' => $role->id]);
    }

    public function test_role_validation_rejects_duplicate_names_and_unknown_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');

        $response = $this->actingAs($admin)->post('/admin/roles', ['name' => 'Viewer', 'permissions' => ['does.not.exist']]);

        $response->assertSessionHasErrors(['name', 'permissions.0']);
        $this->assertDatabaseCount('roles', 10);
    }

    public function test_role_validation_rejects_permissions_from_another_guard(): void
    {
        $manager = User::factory()->create();
        $manager->givePermissionTo(Permission::create(['name' => 'roles.create', 'guard_name' => 'web']));
        Permission::create(['name' => 'api.secret', 'guard_name' => 'api']);

        $this->actingAs($manager)->post('/admin/roles', ['name' => 'Invalid', 'permissions' => ['api.secret']])
            ->assertSessionHasErrors('permissions.0');

        $this->assertDatabaseMissing('roles', ['name' => 'Invalid']);
    }

    public function test_assigned_roles_and_system_administrator_role_cannot_be_deleted(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');
        $member = User::factory()->create();
        $member->assignRole('Viewer');

        $this->actingAs($admin)->delete(route('admin.roles.destroy', Role::findByName('Viewer', 'web')))->assertSessionHasErrors('role');
        $this->delete(route('admin.roles.destroy', Role::findByName('superadmin', 'web')))->assertSessionHasErrors('role');
        $this->assertDatabaseHas('roles', ['name' => 'Viewer']);
        $this->assertDatabaseHas('roles', ['name' => 'superadmin']);
    }

    public function test_unassigned_custom_role_can_be_deleted(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');
        $role = Role::create(['name' => 'Temporary', 'guard_name' => 'web']);

        $this->actingAs($admin)->delete(route('admin.roles.destroy', $role))->assertRedirect(route('admin.roles.index'));

        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }

    public function test_role_creation_opens_a_separate_page_with_grouped_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');

        $response = $this->actingAs($admin)->get(route('admin.roles.create'));

        $response->assertOk()
            ->assertViewIs('admin.roles.create')
            ->assertSee('Create Role')
            ->assertSee('ব্যবহারকারী ব্যবস্থাপনা')
            ->assertSee('id="rolePermissionSearch"', false)
            ->assertSee('id="roleSelectedCount"', false)
            ->assertSee('/assets/admin/role-form.css', false)
            ->assertSee('/assets/admin/role-form.js', false)
            ->assertSee(route('admin.roles.store'), false)
            ->assertDontSee('name="_method"', false)
            ->assertDontSee('Role List');
    }

    public function test_role_list_links_to_create_page_without_inline_form(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');

        $this->actingAs($admin)->get(route('admin.roles.index'))->assertOk()
            ->assertSee(route('admin.roles.create'), false)
            ->assertDontSee('id="roleForm"', false);
    }

    public function test_failed_role_creation_preserves_selected_permissions_on_create_page(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');

        $this->actingAs($admin)->from(route('admin.roles.create'))
            ->post(route('admin.roles.store'), ['name' => 'Viewer', 'permissions' => ['users.view']])
            ->assertRedirect(route('admin.roles.create'))
            ->assertSessionHasErrors('name');

        $this->get(route('admin.roles.create'))->assertOk()
            ->assertSee('value="Viewer"', false)
            ->assertSee('value="users.view" checked', false)
            ->assertDontSee('value="dashboard.view" checked', false);
        $this->assertDatabaseCount('roles', 10);
    }

    public function test_role_create_page_requires_role_management_permission(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.roles.create'))->assertForbidden();
    }

    public function test_role_edit_opens_a_separate_page_with_existing_values(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');
        $role = Role::findByName('Viewer', 'web');

        $response = $this->actingAs($admin)->get(route('admin.roles.edit', $role));

        $response->assertOk()
            ->assertViewIs('admin.roles.edit')
            ->assertSee('Edit Role')
            ->assertSee('value="Viewer"', false)
            ->assertSee('value="dashboard.view" checked', false)
            ->assertSee(route('admin.roles.update', $role), false)
            ->assertSee(route('admin.roles.index'), false)
            ->assertDontSee('Role List');
    }

    public function test_failed_role_update_returns_to_edit_page_with_submitted_values(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');
        $role = Role::findByName('Viewer', 'web');

        $this->actingAs($admin)->from(route('admin.roles.edit', $role))
            ->put(route('admin.roles.update', $role), ['name' => 'Org Admin'])
            ->assertRedirect(route('admin.roles.edit', $role))
            ->assertSessionHasErrors('name');

        $this->get(route('admin.roles.edit', $role))->assertOk()
            ->assertSee('value="Org Admin"', false)
            ->assertDontSee('value="dashboard.view" checked', false);
        $this->assertDatabaseHas('roles', ['id' => $role->id, 'name' => 'Viewer']);
    }

    public function test_superadmin_can_edit_their_own_role_and_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');
        $role = Role::findByName('superadmin', 'web');
        Permission::create(['name' => 'reports.view', 'guard_name' => 'web']);

        $this->actingAs($admin)->get(route('admin.roles.edit', $role))->assertOk();
        $this->put(route('admin.roles.update', $role), [
            'name' => 'superadmin',
            'permissions' => ['dashboard.view', 'roles.edit', 'users.assign-roles', 'reports.view'],
        ])->assertRedirect(route('admin.roles.index'));

        $this->assertTrue($role->fresh()->hasPermissionTo('reports.view'));
        $this->assertFalse($role->fresh()->hasPermissionTo('users.create'));
        $this->assertDatabaseHas('roles', ['id' => $role->id, 'name' => 'superadmin']);
    }

    public function test_other_role_managers_cannot_edit_the_superadmin_role(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $manager = User::factory()->create();
        $manager->givePermissionTo('roles.edit');
        $role = Role::findByName('superadmin', 'web');

        $this->actingAs($manager)->get(route('admin.roles.edit', $role))->assertForbidden();
        $this->put(route('admin.roles.update', $role), ['name' => 'Renamed'])->assertForbidden();

        $this->assertDatabaseHas('roles', ['id' => $role->id, 'name' => 'superadmin']);
    }

    public function test_permission_editor_can_update_and_delete_existing_custom_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $manager = User::factory()->create();
        $manager->givePermissionTo(['permissions.edit', 'permissions.delete']);
        $permission = Permission::create(['name' => 'custom-members.view', 'guard_name' => 'web']);

        $this->actingAs($manager)->put(route('admin.permissions.update', $permission), ['name' => 'custom-members.read', 'guard_name' => 'api'])
            ->assertRedirect(route('admin.permissions.index'));
        $this->assertDatabaseHas('permissions', ['id' => $permission->id, 'name' => 'custom-members.read', 'guard_name' => 'web']);
        $this->delete(route('admin.permissions.destroy', $permission))->assertRedirect(route('admin.permissions.index'));
        $this->assertDatabaseMissing('permissions', ['id' => $permission->id]);
    }

    public function test_system_and_assigned_permissions_cannot_be_deleted(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');
        $custom = Permission::create(['name' => 'custom-members.view', 'guard_name' => 'web']);
        Role::findByName('Viewer', 'web')->givePermissionTo($custom);

        $this->actingAs($admin)->delete(route('admin.permissions.destroy', Permission::findByName('roles.edit', 'web')))->assertSessionHasErrors('permission');
        $this->delete(route('admin.permissions.destroy', $custom))->assertSessionHasErrors('permission');
        $this->assertDatabaseHas('permissions', ['id' => $custom->id]);
    }

    public function test_invalid_permission_key_is_rejected(): void
    {
        $manager = User::factory()->create();
        $manager->givePermissionTo(Permission::create(['name' => 'permissions.edit', 'guard_name' => 'web']));
        $permission = Permission::create(['name' => 'custom-members.view', 'guard_name' => 'web']);

        $this->actingAs($manager)->put(route('admin.permissions.update', $permission), ['name' => '<script>alert(1)</script>'])->assertSessionHasErrors('name');

        $this->assertDatabaseHas('permissions', ['id' => $permission->id, 'name' => 'custom-members.view']);
    }

    public function test_role_assignment_replaces_existing_roles_and_changes_effective_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');
        $member = User::factory()->create();
        $member->assignRole('Viewer');

        $this->actingAs($admin)->put(route('admin.user-roles.update', $member), ['roles' => ['Org Admin']])->assertRedirect(route('admin.user-roles.index'));

        $member->refresh();
        $this->assertTrue($member->can('users.create'));
        $this->assertFalse($member->hasRole('Viewer'));
        $this->assertFalse($member->can('roles.edit'));
    }

    public function test_other_users_cannot_change_their_own_roles(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $manager = User::factory()->create();
        $manager->assignRole('Viewer');
        $manager->givePermissionTo('users.assign-roles');

        $this->actingAs($manager)->put(route('admin.user-roles.update', $manager), ['roles' => []])->assertSessionHasErrors('roles');

        $this->assertTrue($manager->fresh()->hasRole('Viewer'));
    }

    public function test_superadmin_can_replace_their_own_role_assignments(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');

        $this->actingAs($admin)->put(route('admin.user-roles.update', $admin), ['roles' => ['Viewer']])
            ->assertRedirect(route('admin.user-roles.index'));

        $this->assertTrue($admin->fresh()->hasRole('Viewer'));
        $this->assertFalse($admin->fresh()->hasRole('superadmin'));
    }

    public function test_superadmin_can_assign_the_superadmin_role_to_other_users(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');
        $member = User::factory()->create();

        $this->actingAs($admin)->put(route('admin.user-roles.update', $member), ['roles' => ['superadmin']])
            ->assertRedirect(route('admin.user-roles.index'));

        $this->assertTrue($member->fresh()->hasRole('superadmin'));
    }

    public function test_superadmin_management_pages_show_own_edit_and_assignment_controls(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');
        $role = Role::findByName('superadmin', 'web');

        $this->actingAs($admin)->get(route('admin.roles.index'))->assertOk()->assertSee(route('admin.roles.edit', $role), false);
        $this->get(route('admin.user-roles.index'))->assertOk()->assertSee('action="'.route('admin.user-roles.update', $admin).'"', false);
    }

    public function test_role_forms_show_permission_names_without_details(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');
        $role = Role::findByName('Viewer', 'web');
        Permission::create([
            'name' => 'reports.view', 'guard_name' => 'web',
            'name_bn' => 'রিপোর্ট দেখা', 'details_bn' => 'Hidden permission details for this test',
        ]);

        $this->actingAs($admin)->get(route('admin.roles.create'))->assertOk()
            ->assertSee('রিপোর্ট দেখা')->assertDontSee('Hidden permission details for this test');
        $this->get(route('admin.roles.edit', $role))->assertOk()
            ->assertSee('রিপোর্ট দেখা')->assertDontSee('Hidden permission details for this test');
    }

    public function test_non_administrators_cannot_assign_super_admin(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $manager = User::factory()->create();
        $manager->givePermissionTo('users.assign-roles');
        $member = User::factory()->create();

        $this->actingAs($manager)->put(route('admin.user-roles.update', $member), ['roles' => ['superadmin']])->assertForbidden();

        $this->assertFalse($member->fresh()->hasRole('superadmin'));
    }

    public function test_unauthorized_users_cannot_write_roles_permissions_or_assignments(): void
    {
        $member = User::factory()->create();
        $target = User::factory()->create();
        $role = Role::create(['name' => 'Reader', 'guard_name' => 'web']);
        $permission = Permission::create(['name' => 'custom-members.view', 'guard_name' => 'web']);

        $this->actingAs($member)->post('/admin/roles', ['name' => 'Unauthorized'])->assertForbidden();
        $this->put(route('admin.roles.update', $role), ['name' => 'Unauthorized'])->assertForbidden();
        $this->delete(route('admin.roles.destroy', $role))->assertForbidden();
        $this->post('/admin/permissions', ['name' => 'unauthorized.create'])->assertStatus(405);
        $this->put(route('admin.permissions.update', $permission), ['name' => 'unauthorized.edit'])->assertForbidden();
        $this->delete(route('admin.permissions.destroy', $permission))->assertForbidden();
        $this->put(route('admin.user-roles.update', $target), ['roles' => ['Reader']])->assertForbidden();
        $this->assertDatabaseHas('roles', ['id' => $role->id, 'name' => 'Reader']);
        $this->assertDatabaseHas('permissions', ['id' => $permission->id, 'name' => 'custom-members.view']);
        $this->assertDatabaseMissing('model_has_roles', ['model_id' => $target->id]);
    }

    public function test_role_names_are_escaped_on_management_page(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');
        $name = '<script>alert(1)</script>';
        Role::create(['name' => $name, 'guard_name' => 'web']);

        $this->actingAs($admin)->get('/admin/roles')->assertOk()->assertSee($name)->assertDontSee($name, false);
    }

    public function test_seeding_is_repeatable_and_does_not_assign_privileges_to_users(): void
    {
        $member = User::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(RolePermissionSeeder::class);

        $this->assertDatabaseCount('roles', 10);
        $this->assertDatabaseCount('permissions', 58);
        $this->assertFalse($member->fresh()->can('roles.edit'));
        $this->assertDatabaseCount('model_has_roles', 0);
    }
}
