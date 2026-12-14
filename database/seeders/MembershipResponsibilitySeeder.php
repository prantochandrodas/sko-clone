<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipResponsibilitySeeder extends Seeder
{
    public function run(): void
    {
        $icon = 'fa-solid fa-circle-check';
        $now  = now();

        $rows = [
            ['title_bn' => 'সংগঠনের সংবিধান, নীতিমালা ও সিদ্ধান্ত মেনে চলা।', 'title_en' => "Adhering to the organization's constitution, policies, and decisions."],
            ['title_bn' => 'সাংগঠনিক কার্যক্রমে সক্রিয়ভাবে অংশগ্রহণ করা।', 'title_en' => 'Actively participating in organizational activities.'],
            ['title_bn' => 'পেশাগত মর্যাদায়ন ও শিক্ষার উন্নয়নে কাজ করা।', 'title_en' => 'Working for professional dignity and the improvement of education.'],
            ['title_bn' => 'সদস্য ফি নিয়মিত প্রদান করা।', 'title_en' => 'Paying membership fees regularly.'],
            ['title_bn' => 'সংগঠনের মর্যাদা ও সুনাম রক্ষা করা।', 'title_en' => "Protecting the organization's dignity and reputation."],
        ];

        foreach ($rows as $index => $row) {
            $exists = DB::table('membership_responsibilities')
                ->where('title_bn', $row['title_bn'])
                ->exists();

            DB::table('membership_responsibilities')->updateOrInsert(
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
