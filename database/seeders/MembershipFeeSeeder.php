<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipFeeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $rows = [
            ['title_bn' => 'সাধারণ সদস্য', 'title_en' => 'General Member', 'subtitle_bn' => 'বার্ষিক ফি: ৫০০৳', 'subtitle_en' => 'Annual fee: 500 TK', 'is_note' => 0],
            ['title_bn' => 'জীবন সদস্য', 'title_en' => 'Life Member', 'subtitle_bn' => 'এককালীন ফি: ৫,০০০৳', 'subtitle_en' => 'One-time fee: 5,000 TK', 'is_note' => 0],
            ['title_bn' => 'নবায়ন ফি', 'title_en' => 'Renewal Fee', 'subtitle_bn' => 'প্রতি বছর: ২০০৳', 'subtitle_en' => 'Per year: 200 TK', 'is_note' => 0],
            // Info alert shown under the table
            ['title_bn' => 'ফি সংক্রান্ত নোট', 'title_en' => 'Fee note', 'subtitle_bn' => 'ফি-এর পরিমাণ সহযোগী সংগঠনভেদে ভিন্ন হতে পারে। বিস্তারিত জানতে সংশ্লিষ্ট সংগঠনের নিয়মাবলি দেখুন।', 'subtitle_en' => "Fee amounts may vary by associate organization. Please see the respective organization's rules for details.", 'is_note' => 1],
        ];

        foreach ($rows as $index => $row) {
            $exists = DB::table('membership_fees')
                ->where('title_bn', $row['title_bn'])
                ->exists();

            DB::table('membership_fees')->updateOrInsert(
                ['title_bn' => $row['title_bn']],
                [
                    'title_en'    => $row['title_en'],
                    'subtitle_bn' => $row['subtitle_bn'],
                    'subtitle_en' => $row['subtitle_en'],
                    'is_note'     => $row['is_note'],
                    'sort_order'  => $index + 1,
                    'is_active'   => 1,
                    'updated_at'  => $now,
                ] + ($exists ? [] : ['created_at' => $now])
            );
        }
    }
}
