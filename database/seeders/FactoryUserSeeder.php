<?php

namespace Database\Seeders;

use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FactoryUserSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([RolePermissionSeeder::class, OrganizationUnitSeeder::class]);
        $organizations = Organization::query()->whereIn('code', ['ORG-0001', 'ORG-0002', 'ORG-0003', 'ORG-0004', 'ORG-0005'])->orderBy('code')->get();
        $areas = GeographicArea::query()->get()->keyBy('id');
        $units = OrganizationUnit::query()->whereIn('organization_id', $organizations->modelKeys())->whereIn('level', ['upazila', 'metropolitan'])->orderBy('id')->get()->groupBy('organization_id');

        DB::transaction(function () use ($organizations, $areas, $units): void {
            for ($index = 1; $index <= 50; $index++) {
                $username = 'factory_user_'.str_pad((string) $index, 3, '0', STR_PAD_LEFT);
                $email = $username.'@sko.test';
                if (User::query()->where('username', $username)->orWhere('email', $email)->exists()) {
                    continue;
                }
                $organization = $organizations[($index - 1) % $organizations->count()];
                $organizationIds = [$organization->id];
                $organizationUnits = $units->get($organization->id);
                $upazilas = $organizationUnits->where('level', 'upazila')->values();
                $metropolitans = $organizationUnits->where('level', 'metropolitan')->values();
                $selectedUnits = collect([$upazilas[($index - 1) % $upazilas->count()], $metropolitans[($index - 1) % $metropolitans->count()]]);
                if ($index % 3 === 0) {
                    $second = $organizations[$index % $organizations->count()];
                    $organizationIds[] = $second->id;
                    $selectedUnits->push($units->get($second->id)->where('level', 'upazila')->values()[$index % $upazilas->count()]);
                }
                $areaIds = [];
                foreach ($selectedUnits as $unit) {
                    $identifier = $unit->geographic_area_id;
                    while ($identifier && ! in_array($identifier, $areaIds, true)) {
                        $areaIds[] = $identifier;
                        $identifier = $areas->get($identifier)?->parent_id;
                    }
                }
                User::factory()->withAccess($organizationIds, $areaIds, $selectedUnits->pluck('id')->all())
                    ->withRole($index % 2 === 0 ? 'Org Admin' : 'Unit Admin')->create([
                        'username' => $username, 'email' => $email,
                        'user_code' => 'SKO-F'.str_pad((string) $index, 4, '0', STR_PAD_LEFT),
                        'organization' => $organization->acronym, 'unit_level' => 'multiple',
                        'unit_name' => $selectedUnits->first()->name_en, 'change_password' => true,
                    ]);
            }
        });
    }
}
