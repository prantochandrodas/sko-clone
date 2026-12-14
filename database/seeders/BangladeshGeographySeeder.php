<?php

namespace Database\Seeders;

use App\Models\GeographicArea;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BangladeshGeographySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataset = json_decode(file_get_contents(__DIR__.'/data/bangladesh-geography.json'), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($dataset): void {
            foreach (['division', 'district', 'upazila', 'metropolitan'] as $type) {
                $identifiers = GeographicArea::query()->pluck('id', 'code');
                $existing = GeographicArea::query()->where('type', $type)->pluck('code')->all();
                $records = [];
                foreach ($dataset['areas'] as $index => $area) {
                    if ($area['type'] !== $type || in_array($area['code'], $existing, true)) {
                        continue;
                    }
                    $records[] = [
                        'code' => $area['code'], 'type' => $type,
                        'name_bn' => $area['name_bn'], 'name_en' => $area['name_en'],
                        'parent_id' => $area['parent_code'] ? $identifiers[$area['parent_code']] : null,
                        'sort_order' => $index + 1, 'status' => 'active',
                        'created_at' => now(), 'updated_at' => now(),
                    ];
                }
                foreach (array_chunk($records, 100) as $chunk) {
                    GeographicArea::query()->insertOrIgnore($chunk);
                }
            }
        });
    }
}
