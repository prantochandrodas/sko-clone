<?php

namespace Database\Seeders;

use App\Models\VerifyStep;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class VerifyStepSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title_bn' => 'যাচাইয়ের পদ্ধতি বেছে নিন', 'title_en' => 'Choose a verification method', 'sort_order' => 1],
            ['title_bn' => 'সদস্য নম্বর বা NID দিন', 'title_en' => 'Enter member number or NID', 'sort_order' => 2],
            ['title_bn' => 'তাৎক্ষণিক ফলাফল দেখুন', 'title_en' => 'See the result instantly', 'sort_order' => 3],
        ];

        foreach ($items as $item) {
            VerifyStep::firstOrCreate(['title_en' => $item['title_en']], $item + ['is_active' => true]);
        }

        foreach (['view', 'create', 'edit', 'delete'] as $action) {
            Permission::firstOrCreate(['name' => "verify-steps.$action", 'guard_name' => 'web']);
        }
    }
}
