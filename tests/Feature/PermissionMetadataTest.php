<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class PermissionMetadataTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_permission_seeder_creates_superadmin_and_keeps_all_web_permissions_synced(): void
    {
        Permission::create(['name' => 'reports.export', 'guard_name' => 'web']);
        Permission::create(['name' => 'api.secret', 'guard_name' => 'api']);

        $this->seed(PermissionSeeder::class);

        $role = Role::findByName('superadmin', 'web');
        $roleId = $role->id;
        $this->assertCount(59, $role->permissions);
        $this->assertTrue($role->hasPermissionTo('reports.export'));
        $this->assertFalse($role->permissions->contains('name', 'api.secret'));
        Permission::create(['name' => 'reports.print', 'guard_name' => 'web']);

        $this->seed(PermissionSeeder::class);

        $this->assertDatabaseCount('roles', 1);
        $this->assertSame($roleId, Role::findByName('superadmin', 'web')->id);
        $this->assertTrue($role->fresh()->hasPermissionTo('reports.print'));
        $this->assertCount(60, $role->fresh()->permissions);
    }

    public function test_permission_seeder_stores_group_and_bangla_details(): void
    {
        $this->seed(PermissionSeeder::class);

        $this->assertDatabaseHas('permissions', [
            'name' => 'users.create',
            'guard_name' => 'web',
            'group_name' => 'ব্যবহারকারী ব্যবস্থাপনা',
            'name_bn' => 'নতুন ব্যবহারকারী তৈরি',
            'details_bn' => 'ব্যক্তিগত তথ্য, যোগাযোগ ও অ্যাকাউন্টের তথ্য দিয়ে নতুন ব্যবহারকারী তৈরি করার অনুমতি।',
        ]);
        $this->assertDatabaseCount('permissions', 58);
    }

    public function test_reseeding_updates_metadata_without_replacing_permission_ids_or_role_assignments(): void
    {
        $permission = Permission::create([
            'name' => 'users.view', 'guard_name' => 'web', 'group_name' => 'পুরোনো গ্রুপ', 'name_bn' => 'পুরোনো নাম',
        ]);
        $role = Role::create(['name' => 'Existing Reader', 'guard_name' => 'web']);
        $role->givePermissionTo($permission);
        $custom = Permission::create(['name' => 'reports.print', 'guard_name' => 'web', 'name_bn' => 'প্রিন্ট করা']);

        $this->seed(PermissionSeeder::class);
        $this->seed(PermissionSeeder::class);

        $this->assertDatabaseHas('permissions', ['id' => $permission->id, 'name_bn' => 'ব্যবহারকারীর তালিকা দেখা', 'group_name' => 'ব্যবহারকারী ব্যবস্থাপনা']);
        $this->assertDatabaseHas('role_has_permissions', ['role_id' => $role->id, 'permission_id' => $permission->id]);
        $this->assertDatabaseHas('permissions', ['id' => $custom->id, 'name_bn' => 'প্রিন্ট করা']);
        $this->assertDatabaseCount('permissions', 59);
    }

    public function test_permission_and_role_pages_display_bangla_metadata(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');

        $this->actingAs($admin)->get('/admin/permissions?search=users')->assertOk()
            ->assertSee('ব্যবহারকারী ব্যবস্থাপনা')
            ->assertSee('নতুন ব্যবহারকারী তৈরি')
            ->assertSee('ব্যক্তিগত তথ্য, যোগাযোগ ও অ্যাকাউন্টের তথ্য দিয়ে নতুন ব্যবহারকারী তৈরি করার অনুমতি।');
        $this->get('/admin/roles/create')->assertOk()
            ->assertSee('ড্যাশবোর্ড ও বিশ্লেষণ')
            ->assertSee('ব্যবহারকারী ব্যবস্থাপনা');
    }

    public function test_manager_can_update_custom_permission_metadata(): void
    {
        $manager = User::factory()->create();
        $manager->givePermissionTo(Permission::create(['name' => 'permissions.edit', 'guard_name' => 'web']));
        $permission = Permission::create(['name' => 'members.view', 'guard_name' => 'web']);
        $payload = [
            'name' => 'members.view', 'group_name' => 'সদস্য ব্যবস্থাপনা',
            'name_bn' => 'সদস্যের তথ্য দেখা', 'details_bn' => 'সদস্যদের তথ্য দেখার অনুমতি।',
        ];

        $this->actingAs($manager)->put(route('admin.permissions.update', $permission), $payload)
            ->assertRedirect(route('admin.permissions.index'));

        $this->assertDatabaseHas('permissions', ['id' => $permission->id, ...$payload, 'guard_name' => 'web']);
    }

    public function test_permission_search_matches_bangla_group_names(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('superadmin');

        $response = $this->actingAs($admin)->get(route('admin.permissions.index', ['search' => 'ব্যবহারকারী ব্যবস্থাপনা']));

        $response->assertOk()->assertSee('users.view')->assertSee('users.create')->assertDontSee('dashboard.view');
    }

    public function test_custom_bangla_metadata_is_escaped_in_list_and_edit_form(): void
    {
        $manager = User::factory()->create();
        $manager->givePermissionTo(Permission::create(['name' => 'permissions.edit', 'guard_name' => 'web']));
        $manager->givePermissionTo(Permission::create(['name' => 'permissions.view', 'guard_name' => 'web']));
        $unsafe = '<script>alert(1)</script>';
        $permission = Permission::create([
            'name' => 'members.view', 'guard_name' => 'web',
            'group_name' => $unsafe, 'name_bn' => $unsafe, 'details_bn' => $unsafe,
        ]);

        $this->actingAs($manager)->get('/admin/permissions')->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false);
        $this->get(route('admin.permissions.edit', $permission))->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false);
    }

    public function test_permission_metadata_validation_rejects_invalid_values(): void
    {
        $manager = User::factory()->create();
        $manager->givePermissionTo(Permission::create(['name' => 'permissions.edit', 'guard_name' => 'web']));
        $permission = Permission::create(['name' => 'members.view', 'guard_name' => 'web']);

        $this->actingAs($manager)->put(route('admin.permissions.update', $permission), [
            'name' => 'members.view', 'group_name' => ['invalid'], 'name_bn' => str_repeat('a', 151), 'details_bn' => str_repeat('a', 2001),
        ])->assertSessionHasErrors(['group_name', 'name_bn', 'details_bn']);

        $this->assertDatabaseHas('permissions', ['id' => $permission->id, 'name' => 'members.view', 'group_name' => null]);
    }
}
