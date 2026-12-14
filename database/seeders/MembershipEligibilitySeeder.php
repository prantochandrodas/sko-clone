<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipEligibilitySeeder extends Seeder
{
    public function run(): void
    {
        $icon = 'fa-solid fa-circle-check';
        $now  = now();

        $rows = [
            ['title_bn' => 'বাংলাদেশের কোনো স্বীকৃত শিক্ষা প্রতিষ্ঠানের শিক্ষক বা কর্মচারী হতে হবে।', 'title_en' => 'Must be a teacher or employee of a recognized educational institution in Bangladesh.'],
            ['title_bn' => 'নির্ধারিত সহযোগী সংগঠনের সংবিধান ও উদ্দেশ্যের সঙ্গে একমত হতে হবে।', 'title_en' => 'Must agree with the constitution and objectives of the respective associate organization.'],
            ['title_bn' => 'সৎ, নৈতিক ও পেশাগতভাবে প্রণোদিত হতে হবে।', 'title_en' => 'Must be honest, ethical and professionally motivated.'],
            ['title_bn' => 'সাংগঠনিক শৃঙ্খলা ও সিদ্ধান্ত মেনে চলার অঙ্গীকার থাকতে হবে।', 'title_en' => 'Must pledge to abide by organizational discipline and decisions.'],
        ];

        foreach ($rows as $index => $row) {
            $exists = DB::table('membership_eligibilities')
                ->where('title_bn', $row['title_bn'])
                ->exists();

            DB::table('membership_eligibilities')->updateOrInsert(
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
