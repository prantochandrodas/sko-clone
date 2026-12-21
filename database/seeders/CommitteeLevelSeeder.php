<?php

namespace Database\Seeders;

use App\Models\CommitteeLevel;
use Illuminate\Database\Seeder;

class CommitteeLevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['code' => 'central', 'name_bn' => 'কেন্দ্রীয়', 'name_en' => 'Central', 'badge_color' => 'level-central', 'sort_order' => 1, 'is_active' => true],
            ['code' => 'division', 'name_bn' => 'বিভাগীয়', 'name_en' => 'Division', 'badge_color' => 'level-division', 'sort_order' => 2, 'is_active' => true],
            ['code' => 'district', 'name_bn' => 'জেলা', 'name_en' => 'District', 'badge_color' => 'level-district', 'sort_order' => 3, 'is_active' => true],
            ['code' => 'metropolitan', 'name_bn' => 'মহানগর', 'name_en' => 'Metropolitan', 'badge_color' => 'level-metropolitan', 'sort_order' => 4, 'is_active' => true],
            ['code' => 'upazila', 'name_bn' => 'উপজেলা/থানা', 'name_en' => 'Upazila/Thana', 'badge_color' => 'level-upazila', 'sort_order' => 5, 'is_active' => true],
            ['code' => 'local', 'name_bn' => 'স্থানীয় ইউনিট', 'name_en' => 'Local Unit', 'badge_color' => 'level-upazila', 'sort_order' => 6, 'is_active' => true],
        ];

        foreach ($levels as $level) {
            CommitteeLevel::query()->updateOrCreate(
                ['code' => $level['code']],
                $level
            );
        }
    }
}
