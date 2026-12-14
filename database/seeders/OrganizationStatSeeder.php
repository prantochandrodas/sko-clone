<?php

namespace Database\Seeders;

use App\Models\OrganizationStat;
use Illuminate\Database\Seeder;

class OrganizationStatSeeder extends Seeder
{
    public function run(): void
    {
        $organizationId = 1;

        $stats = [
            [
                'title_bn' => 'মোট সদস্য',
                'title_en' => 'Total members',
                'value' => 12,
                'icon' => 'fa-solid fa-users',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title_bn' => 'কেন্দ্রীয় কমিটি',
                'title_en' => 'Central committees',
                'value' => 1,
                'icon' => 'fa-solid fa-sitemap',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title_bn' => 'বিভাগীয় কমিটি',
                'title_en' => 'Division committees',
                'value' => 8,
                'icon' => 'fa-solid fa-building',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title_bn' => 'জেলা কমিটি',
                'title_en' => 'District committees',
                'value' => 72,
                'icon' => 'fa-solid fa-map-location-dot',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title_bn' => 'উপজেলা ও থানা কমিটি',
                'title_en' => 'Upazila and thana committees',
                'value' => 496,
                'icon' => 'fa-solid fa-network-wired',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($stats as $stat) {
            OrganizationStat::updateOrCreate(
                [
                    'organization_id' => $organizationId,
                    'title_en' => $stat['title_en'],
                ],
                array_merge($stat, [
                    'organization_id' => $organizationId,
                ])
            );
        }
    }
}
