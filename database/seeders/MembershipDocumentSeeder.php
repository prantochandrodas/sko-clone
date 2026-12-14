<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $icon = 'fa-solid fa-check';
        $now  = now();

        $rows = [
            ['title_bn' => 'জাতীয় পরিচয়পত্র (NID)-এর কপি', 'title_en' => 'Copy of National Identity Card (NID)'],
            ['title_bn' => 'সাম্প্রতিক পাসপোর্ট সাইজের ছবি (JPG/PNG)', 'title_en' => 'Recent passport-size photograph (JPG/PNG)'],
            ['title_bn' => 'শিক্ষা প্রতিষ্ঠানের পরিচয়পত্র / নিয়োগপত্র / সনদ', 'title_en' => 'Institutional ID card / appointment letter / certificate'],
            ['title_bn' => 'পেশাগত অভিজ্ঞতার প্রশংসাপত্র (প্রযোজ্য ক্ষেত্রে)', 'title_en' => 'Professional experience certificate (if applicable)'],
            ['title_bn' => 'অন্যান্য প্রাসঙ্গিক নথি (সংগঠনভেদে)', 'title_en' => 'Other relevant documents (varies by organization)'],
        ];

        foreach ($rows as $index => $row) {
            $exists = DB::table('membership_documents')
                ->where('title_bn', $row['title_bn'])
                ->exists();

            DB::table('membership_documents')->updateOrInsert(
                ['title_bn' => $row['title_bn']],
                [
                    'title_en'   => $row['title_en'],
                    'icon'       => $icon,
                    'sort_order' => $index + 1,
                    'is_active'  => 1,
                    'updated_at' => $now,
                ] + ($exists ? [] : ['created_at' => $now])
            );
        }
    }
}
