<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipInstructionSeeder extends Seeder
{
    public function run(): void
    {
        $icon = 'fa-solid fa-circle-dot';
        $now  = now();

        $rows = [
            ['title_bn' => 'প্রতিটি ব্যক্তির একটি Central SKO Profile থাকবে।', 'title_en' => 'Each individual will have a Central SKO Profile.'],
            ['title_bn' => 'সহযোগী সংগঠনভেদে আলাদাভাবে সদস্যপদ গ্রহণ ও ফি প্রদান করতে হবে।', 'title_en' => 'Membership must be taken and fees paid separately for each associate organization.'],
            ['title_bn' => 'অসত্য তথ্য প্রদান করলে আবেদন বাতিল হতে পারে।', 'title_en' => 'Providing false information may result in cancellation of the application.'],
            ['title_bn' => 'আবেদন পর্যবেক্ষণ ও অনুমোদন সম্পূর্ণভাবে সংগঠন কর্তৃপক্ষের এখতিয়ারভুক্ত।', 'title_en' => 'Review and approval of applications is entirely at the discretion of the organization authority.'],
        ];

        foreach ($rows as $index => $row) {
            $exists = DB::table('membership_instructions')
                ->where('title_bn', $row['title_bn'])
                ->exists();

            DB::table('membership_instructions')->updateOrInsert(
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
