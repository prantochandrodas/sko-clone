<?php

namespace Database\Seeders;

use App\Models\VerifyMemberBanner;
use Illuminate\Database\Seeder;

class VerifyMemberBannerSeeder extends Seeder
{
    public function run(): void
    {
        VerifyMemberBanner::updateOrCreate(
            ['title_en' => 'Member Verification'],
            [
                'title_bn' => 'সদস্য যাচাই (Member Verification)',
                'title_en' => 'Member Verification',
                'subtitle_bn' => 'SKO এবং এর সহযোগী সংগঠনের নিবন্ধিত সদস্যদের তথ্য যাচাই করুন',
                'subtitle_en' => 'Verify the information of registered members of SKO and its affiliated organizations',
                'banner_image' => null, // Optional: e.g. 'uploads/verify-member-banners/images/banner.jpg'
                'is_active' => true,
            ]
        );
    }
}
