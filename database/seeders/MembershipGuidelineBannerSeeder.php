<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipGuidelineBannerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('membership_guideline_banners')->updateOrInsert(
            ['id' => 1],
            [
                'title_bn'    => "সদস্য হওয়ার নিয়মাবলি",
                'title_en'    => "Membership Guidelines",
                'subtitle_bn' => "SKO এবং এর সহযোগী সংগঠনসমূহের সদস্যপদ অর্জনের নিয়ম, শর্ত ও প্রক্রিয়া",
                'subtitle_en' => "Rules, conditions and process for obtaining membership of SKO and its associate organizations",
                'banner_image' => 'uploads/membership-guideline-banners/images/FIwInti9vr1lrdHIo7MfEA9ZlPUrCATENzJYOeHC.png',
                'is_active'   => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]
        );
    }
}
