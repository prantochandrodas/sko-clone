<?php

namespace Database\Seeders;

use App\Models\OrganizationBanner;
use Illuminate\Database\Seeder;

class OrganizationBannerSeeder extends Seeder
{
    public function run(): void
    {
        OrganizationBanner::updateOrCreate(
            ['title_en' => 'Affiliated Organizations'],
            [
                'title_bn' => 'সহযোগী সংগঠনসমূহ',
                'title_en' => 'Affiliated Organizations',
                'subtitle_bn' => 'SKO-এর অধিভুক্ত ও সহযোগী সংগঠনসমূহের তালিকা ও তথ্য দেখুন',
                'subtitle_en' => 'Explore the directory and details of SKO affiliated organizations',
                'banner_image' => null,
                'is_active' => true,
            ]
        );
    }
}
