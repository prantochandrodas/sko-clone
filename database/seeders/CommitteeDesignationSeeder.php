<?php

namespace Database\Seeders;

use App\Models\CommitteeDesignation;
use Illuminate\Database\Seeder;

class CommitteeDesignationSeeder extends Seeder
{
    public function run(): void
    {
        $designations = [
            ['name_bn' => 'সভাপতি', 'name_en' => 'President', 'category' => 'primary', 'badge_color' => 'bg-blue', 'sort_order' => 1, 'is_active' => true],
            ['name_bn' => 'চেয়ারম্যান', 'name_en' => 'Chairman', 'category' => 'primary', 'badge_color' => 'bg-blue', 'sort_order' => 2, 'is_active' => true],
            ['name_bn' => 'সহ-সভাপতি', 'name_en' => 'Vice President', 'category' => 'executive', 'badge_color' => 'bg-purple', 'sort_order' => 3, 'is_active' => true],
            ['name_bn' => 'সাধারণ সম্পাদক', 'name_en' => 'General Secretary', 'category' => 'primary', 'badge_color' => 'bg-green', 'sort_order' => 4, 'is_active' => true],
            ['name_bn' => 'মহাসচিব', 'name_en' => 'Secretary General', 'category' => 'primary', 'badge_color' => 'bg-green', 'sort_order' => 5, 'is_active' => true],
            ['name_bn' => 'যুগ্ম সাধারণ সম্পাদক', 'name_en' => 'Joint Secretary', 'category' => 'executive', 'badge_color' => 'bg-purple', 'sort_order' => 6, 'is_active' => true],
            ['name_bn' => 'সাংগঠনিক সম্পাদক', 'name_en' => 'Organizing Secretary', 'category' => 'executive', 'badge_color' => 'bg-info', 'sort_order' => 7, 'is_active' => true],
            ['name_bn' => 'কোষাধ্যক্ষ', 'name_en' => 'Treasurer', 'category' => 'executive', 'badge_color' => 'bg-orange', 'sort_order' => 8, 'is_active' => true],
            ['name_bn' => 'প্রচার সম্পাদক', 'name_en' => 'Publicity Secretary', 'category' => 'executive', 'badge_color' => 'bg-info', 'sort_order' => 9, 'is_active' => true],
            ['name_bn' => 'দপ্তর সম্পাদক', 'name_en' => 'Office Secretary', 'category' => 'executive', 'badge_color' => 'bg-success', 'sort_order' => 10, 'is_active' => true],
            ['name_bn' => 'সদস্য', 'name_en' => 'Member', 'category' => 'general', 'badge_color' => 'bg-blue', 'sort_order' => 11, 'is_active' => true],
        ];

        foreach ($designations as $designation) {
            CommitteeDesignation::query()->updateOrCreate(
                ['name_bn' => $designation['name_bn']],
                $designation
            );
        }
    }
}
