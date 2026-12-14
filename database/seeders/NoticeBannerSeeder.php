<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NoticeBannerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('notice_banners')->updateOrInsert(
            ['id' => 1],
            [
                'title_bn'    => "নোটিশ বোর্ড",
                'title_en'    => "Notice Board",
                'subtitle_bn' => "SKO ও সহযোগী সংগঠনের সকল অফিসিয়াল নোটিশ, বিজ্ঞপ্তি ও নির্দেশনা",
                'subtitle_en' => "All official notices, announcements, and directives from SKO and its affiliated organizations",
                'banner_image' => 'uploads/notice-banners/images/FzSwVPJlHhM1sS8aGgVAn5ldUJQDjjiKqpI9Zhzf.png',
                'is_active'   => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]
        );
    }
}
