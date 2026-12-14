<?php

namespace Database\Seeders;

use App\Models\Profession;
use Illuminate\Database\Seeder;

class ProfessionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Doctor' => 'চিকিৎসক', 'Engineer' => 'প্রকৌশলী', 'Businessperson' => 'ব্যবসায়ী'] as $english => $bangla) {
            Profession::query()->where('name_en', $english)->where('name_bn', $bangla)->delete();
        }

        foreach ([
            'Teacher' => 'শিক্ষক',
            'Educational Institution Employee' => 'শিক্ষাপ্রতিষ্ঠানের কর্মচারী',
            'Librarian' => 'গ্রন্থাগারিক',
            'Laboratory Assistant' => 'গবেষণাগার সহকারী',
        ] as $english => $bangla) {
            Profession::firstOrCreate(['name_en' => $english], ['name_bn' => $bangla]);
        }
    }
}
