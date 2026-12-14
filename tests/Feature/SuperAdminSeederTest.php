<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class SuperAdminSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_database_seeder_creates_a_superadmin_with_all_web_permissions(): void
    {
        Permission::create(['name' => 'reports.export', 'guard_name' => 'web']);
        Permission::create(['name' => 'api.secret', 'guard_name' => 'api']);

        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'superadmin@sko.test')->firstOrFail();
        $this->assertSame('superadmin', $admin->username);
        $this->assertSame('active', $admin->status);
        $this->assertSame('SKO-0001', $admin->user_code);
        $this->assertTrue($admin->change_password);
        $this->assertTrue(Hash::check('12345', $admin->password));
        $this->assertTrue($admin->hasRole('superadmin'));
        foreach (Permission::query()->where('guard_name', 'web')->get() as $permission) {
            $this->assertTrue($admin->can($permission->name));
        }
        $this->assertFalse($admin->can('api.secret'));
        $this->assertFalse($admin->can('not.a.permission'));
        $this->assertDatabaseCount('users', 55);
    }

    public function test_reseeding_restores_seeded_password_and_does_not_duplicate_the_user(): void
    {
        $this->seed(SuperAdminSeeder::class);
        $admin = User::query()->where('email', 'superadmin@sko.test')->firstOrFail();
        $admin->update(['password' => 'User-Changed-Password-2026!']);
        Permission::create(['name' => 'reports.print', 'guard_name' => 'web']);

        $this->seed(SuperAdminSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('roles', 10);
        $this->assertTrue(Hash::check('12345', $admin->fresh()->password));
        $this->assertTrue($admin->fresh()->can('reports.print'));
    }

    public function test_legacy_super_admin_role_is_renamed_without_losing_assignments(): void
    {
        $legacy = Role::create(['name' => 'Super Admin', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($legacy);

        $this->seed(RolePermissionSeeder::class);

        $this->assertDatabaseHas('roles', ['id' => $legacy->id, 'name' => 'superadmin']);
        $this->assertTrue($user->fresh()->hasRole('superadmin'));
        $this->assertDatabaseMissing('roles', ['name' => 'Super Admin']);
    }

    public function test_superadmin_cannot_create_permissions_via_browser_endpoint(): void
    {
        $this->seed(SuperAdminSeeder::class);
        $admin = User::query()->where('email', 'superadmin@sko.test')->firstOrFail();

        $this->actingAs($admin)->post('/admin/permissions', ['name' => 'reports.download'])->assertStatus(405);

        $this->assertDatabaseMissing('permissions', ['name' => 'reports.download']);
    }
}
