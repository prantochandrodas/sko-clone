<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactBannerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('contact_banners')->truncate();

        DB::table('contact_banners')->insert([
            [
                'title_bn'    => 'যোগাযোগ করুন',
                'title_en'    => 'Contact Us',
                'subtitle_bn' => 'আপনার যেকোনো প্রশ্ন বা মতামত আমাদের জানান। আমরা দ্রুত উত্তর দেওয়ার চেষ্টা করব।',
                'subtitle_en' => 'Reach out with any questions or feedback. We will get back to you as soon as possible.',
                'banner_image' => 'banners/contact-banner.jpg',
                'is_active'   => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
