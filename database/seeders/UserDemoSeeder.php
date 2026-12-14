<?php

namespace Database\Seeders;

use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([RolePermissionSeeder::class, OrganizationUnitSeeder::class]);
        $first = Organization::query()->where('code', 'ORG-0001')->firstOrFail();
        $second = Organization::query()->where('code', 'ORG-0002')->firstOrFail();
        $dhaka = GeographicArea::query()->where('code', 'DHA')->firstOrFail();
        $chattogram = GeographicArea::query()->where('type', 'district')->where('name_en', 'Chattogram')->firstOrFail();
        $unitIds = OrganizationUnit::query()->where('organization_id', $first->id)->where('level', 'upazila')->whereHas('area', fn ($query) => $query->whereIn('code', ['DHA-SAV', 'DHA-DOH']))->get();
        $unitAreas = $unitIds->pluck('geographic_area_id')->unique()->values()->all();
        $unitIds = $unitIds->modelKeys();
        $mixedAreas = [];
        foreach (['division', 'district', 'upazila', 'metropolitan'] as $type) {
            $mixedAreas = array_merge($mixedAreas, GeographicArea::query()->where('type', $type)->orderBy('id')->limit(2)->pluck('id')->all());
        }
        $mixedUnits = OrganizationUnit::query()->where('organization_id', $second->id)->where('level', 'upazila')->orderBy('id')->limit(2)->pluck('id')->all();
        $examples = [
            ['demo_org_admin', 'Org Admin', [$first->id], [], [], []],
            ['demo_multi_org', 'Org Admin', [$first->id, $second->id], $mixedAreas, $mixedUnits, []],
            ['demo_geography', 'Unit Admin', [], [$dhaka->id, $chattogram->id], [], []],
            ['demo_unit_admin', 'Unit Admin', [$first->id], $unitAreas, $unitIds, ['units.delete']],
        ];
        foreach ($examples as [$username, $role, $organizations, $areas, $units, $permissions]) {
            $existing = User::query()->where('username', $username)->orWhere('email', $username.'@sko.test')->first();
            if ($existing) {
                if ($username === 'demo_multi_org' && $existing->access_scope === 'selected' && $existing->assignedAreas->isEmpty() && $existing->assignedUnits->isEmpty() && $existing->assignedOrganizations->modelKeys() === [$first->id, $second->id]) {
                    $existing->assignedAreas()->sync($mixedAreas);
                    $existing->assignedUnits()->sync($mixedUnits);
                }
                if ($username === 'demo_unit_admin' && $existing->access_scope === 'selected' && $existing->assignedAreas->modelKeys() === [$dhaka->id] && $existing->assignedUnits->modelKeys() === $unitIds) {
                    $existing->assignedAreas()->sync($unitAreas);
                }

                continue;
            }
            $user = User::factory()->withAccess($organizations, $areas, $units)->withRole($role)->create([
                'username' => $username, 'email' => $username.'@sko.test', 'change_password' => true,
            ]);
            $user->givePermissionTo($permissions);
        }
    }
}
