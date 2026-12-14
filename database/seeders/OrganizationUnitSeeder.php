<?php

namespace Database\Seeders;

use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizationUnitSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([OrganizationSeeder::class, BangladeshGeographySeeder::class]);

        DB::transaction(function (): void {
            $organizations = Organization::query()->whereIn('code', ['ORG-0001', 'ORG-0002', 'ORG-0003', 'ORG-0004', 'ORG-0005'])->get();
            $dataset = json_decode(file_get_contents(__DIR__.'/data/bangladesh-geography.json'), true, flags: JSON_THROW_ON_ERROR);
            $areas = GeographicArea::query()->whereIn('code', array_column($dataset['areas'], 'code'))->orderBy('sort_order')->get();
            foreach (['central', 'division', 'district', 'metropolitan', 'upazila', 'unit'] as $level) {
                $existing = OrganizationUnit::query()->orderBy('id')->get()->keyBy(fn (OrganizationUnit $unit): string => $unit->organization_id.':'.($unit->geographic_area_id ?? 0).':'.$unit->level);
                $records = [];
                $levelAreas = match ($level) {
                    'central' => collect([null]),
                    'unit' => $areas->where('code', 'DHA-SAV'),
                    default => $areas->where('type', $level),
                };
                foreach ($organizations as $organization) {
                    foreach ($levelAreas as $area) {
                        $key = $organization->id.':'.($area?->id ?? 0).':'.$level;
                        if ($existing->has($key)) {
                            continue;
                        }
                        $parentLevel = match ($level) {
                            'division' => 'central',
                            'district', 'metropolitan' => 'division',
                            'upazila' => 'district',
                            'unit' => 'upazila',
                            default => null,
                        };
                        $parentArea = match ($level) {
                            'central', 'division' => 0,
                            'unit' => $area->id,
                            default => $area->parent_id,
                        };
                        $parent = $parentLevel ? $existing->get($organization->id.':'.$parentArea.':'.$parentLevel) : null;
                        $bnSuffix = ['division' => 'বিভাগীয়', 'district' => 'জেলা', 'upazila' => 'উপজেলা', 'metropolitan' => 'মহানগর', 'unit' => 'স্থানীয়'];
                        $areaNameBn = $area ? preg_replace('/ (বিভাগ|উপজেলা|মহানগর)$/u', '', $area->name_bn) : '';
                        $areaNameEn = $area ? preg_replace('/ (Division|Upazila|Metropolitan)$/', '', $area->name_en) : '';
                        $records[] = [
                            'organization_id' => $organization->id, 'geographic_area_id' => $area?->id,
                            'parent_id' => $parent?->id,
                            'code' => 'ORG-'.$organization->id.'-'.($area?->code ?? 'CENTRAL').($level === 'unit' ? '-LOCAL' : ''),
                            'name_bn' => $level === 'central' ? 'কেন্দ্রীয় ইউনিট' : $areaNameBn.' '.$bnSuffix[$level].' ইউনিট',
                            'name_en' => $level === 'central' ? 'Central Unit' : $areaNameEn.' '.ucfirst($level === 'unit' ? 'local' : $level).' Unit',
                            'level' => $level, 'status' => 'active', 'sort_order' => $area?->sort_order ?? 0,
                            'created_at' => now(), 'updated_at' => now(),
                        ];
                    }
                }
                foreach (array_chunk($records, 100) as $chunk) {
                    OrganizationUnit::query()->insertOrIgnore($chunk);
                }
            }
        });
    }
}
