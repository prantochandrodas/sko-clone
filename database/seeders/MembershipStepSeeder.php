<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipStepSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $rows = [
            ['title_bn' => 'অনলাইনে আবেদন', 'title_en' => 'Apply online', 'subtitle_bn' => 'ওয়েবসাইটের ‘সদস্য নিবন্ধন’ ফর্ম পূরণ করুন।', 'subtitle_en' => 'Fill out the ‘member registration’ form on the website.', 'icon' => 'fa-regular fa-hand-pointer', 'color_class' => 'bg-blue-light'],
            ['title_bn' => 'নথি আপলোড', 'title_en' => 'Upload documents', 'subtitle_bn' => 'প্রয়োজনীয় নথি ও ছবি আপলোড করুন।', 'subtitle_en' => 'Upload the required documents and photo.', 'icon' => 'fa-solid fa-cloud-arrow-up', 'color_class' => 'bg-purple-light'],
            ['title_bn' => 'ফি প্রদান', 'title_en' => 'Pay the fee', 'subtitle_bn' => 'নির্ধারিত সদস্য ফি অনলাইনে/নির্ধারিত মাধ্যমে জমা দিন।', 'subtitle_en' => 'Pay the prescribed membership fee online or via the designated channel.', 'icon' => 'fa-solid fa-money-bill-transfer', 'color_class' => 'bg-orange-light'],
            ['title_bn' => 'আবেদন যাচাই', 'title_en' => 'Application verification', 'subtitle_bn' => 'সংগঠন কর্তৃপক্ষ আপনার আবেদন যাচাই করবে।', 'subtitle_en' => 'The organization authority will verify your application.', 'icon' => 'fa-regular fa-square-check', 'color_class' => 'bg-green-light'],
            ['title_bn' => 'অনুমোদন ও সদস্যপদ', 'title_en' => 'Approval and membership', 'subtitle_bn' => 'অনুমোদনের পর আপনার সদস্যপদ সক্রিয় হবে।', 'subtitle_en' => 'Your membership will be activated after approval.', 'icon' => 'fa-solid fa-user-check', 'color_class' => 'bg-teal-light'],
            ['title_bn' => 'সদস্যপত্র গ্রহণ', 'title_en' => 'Receive membership certificate', 'subtitle_bn' => 'ডিজিটাল সদস্যপত্র (QR সহ) ডাউনলোড করুন এবং প্রয়োজনে প্রিন্ট দিন।', 'subtitle_en' => 'Download the digital membership certificate (with QR) and print it if needed.', 'icon' => 'fa-solid fa-id-card', 'color_class' => 'bg-pink-light'],
        ];

        foreach ($rows as $index => $row) {
            $exists = DB::table('membership_steps')
                ->where('title_bn', $row['title_bn'])
                ->exists();

            DB::table('membership_steps')->updateOrInsert(
                ['title_bn' => $row['title_bn']],
                [
                    'title_en'    => $row['title_en'],
                    'subtitle_bn' => $row['subtitle_bn'],
                    'subtitle_en' => $row['subtitle_en'],
                    'icon'        => $row['icon'],
                    'color_class' => $row['color_class'],
                    'sort_order'  => $index + 1,
                    'is_active'   => 1,
                    'updated_at'  => $now,
                ] + ($exists ? [] : ['created_at' => $now])
            );
        }
    }
}
