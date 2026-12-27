<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $legacyRole = Role::query()->where('name', 'Super Admin')->where('guard_name', 'web')->first();

        if ($legacyRole && ! Role::query()->where('name', 'superadmin')->where('guard_name', 'web')->exists()) {
            $legacyRole->update(['name' => 'superadmin']);
        }

        $this->call(PermissionSeeder::class);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = [
            'Org Admin' => ['dashboard.view', 'users.view', 'users.create', 'organizations.view', 'organizations.edit', 'geography-division.view', 'geography-district.view', 'geography-upazila.view', 'geography-metropolitan.view', 'units.view', 'units.create', 'units.edit', 'units.delete'],
            'Unit Admin' => ['dashboard.view', 'users.view', 'organizations.view', 'geography-division.view', 'geography-district.view', 'geography-upazila.view', 'geography-metropolitan.view', 'units.view', 'units.create', 'units.edit'],
            'Committee Secretary' => ['dashboard.view'],
            'Data Operator' => ['dashboard.view', 'users.view'],
            'Member Services' => ['dashboard.view', 'users.view'],
            'Finance User' => ['dashboard.view'],
            'Approver' => ['dashboard.view'],
            'Content Manager' => ['dashboard.view'],
            'Viewer' => ['dashboard.view'],
        ];

        foreach ($roles as $name => $permissions) {
            $role = Role::findOrCreate($name, 'web');
            $role->givePermissionTo($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
