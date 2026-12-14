<?php

namespace Database\Seeders;

use App\Models\CommitteeType;
use Illuminate\Database\Seeder;

class CommitteeTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name_bn' => 'কেন্দ্রীয় কমিটি',
                'name_en' => 'Central committee',
                'icon' => 'fa-solid fa-sitemap',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name_bn' => 'বিভাগীয় কমিটি',
                'name_en' => 'Division committee',
                'icon' => 'fa-solid fa-building',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name_bn' => 'জেলা কমিটি',
                'name_en' => 'District committee',
                'icon' => 'fa-solid fa-map-location-dot',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name_bn' => 'উপজেলা ও থানা কমিটি',
                'name_en' => 'Upazila and thana committee',
                'icon' => 'fa-solid fa-network-wired',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($types as $type) {
            CommitteeType::updateOrCreate(
                ['name_en' => $type['name_en']],
                $type
            );
        }
    }
}
