<?php

namespace Database\Seeders;

use App\Models\CentralInstructionCategory;
use Illuminate\Database\Seeder;

class CentralInstructionCategorySeeder extends Seeder
{
    public function run(): void
    {
        if (CentralInstructionCategory::query()->exists()) {
            return;
        }

        $categories = [
            [
                'name_bn' => 'নীতিমালা',
                'name_en' => 'Policy',
                'badge_bn' => 'নীতিমালা',
                'badge_en' => 'Policy',
                'badge_class' => 'bg-blue',
                'icon' => 'fa-regular fa-file-lines',
                'sort_order' => 1,
            ],
            [
                'name_bn' => 'পরিপত্র',
                'name_en' => 'Circular',
                'badge_bn' => 'পরিপত্র',
                'badge_en' => 'Circular',
                'badge_class' => 'bg-green',
                'icon' => 'fa-regular fa-envelope',
                'sort_order' => 2,
            ],
            [
                'name_bn' => 'প্রশাসনিক নির্দেশনা',
                'name_en' => 'Administrative Instruction',
                'badge_bn' => 'প্রশাসনিক',
                'badge_en' => 'Admin',
                'badge_class' => 'bg-red',
                'icon' => 'fa-solid fa-gear',
                'sort_order' => 3,
            ],
            [
                'name_bn' => 'সাংগঠনিক নির্দেশনা',
                'name_en' => 'Organizational Instruction',
                'badge_bn' => 'সাংগঠনিক',
                'badge_en' => 'Organizational',
                'badge_class' => 'bg-purple',
                'icon' => 'fa-solid fa-sitemap',
                'sort_order' => 4,
            ],
            [
                'name_bn' => 'সদস্যপদ সংক্রান্ত',
                'name_en' => 'Membership Related',
                'badge_bn' => 'সদস্যপদ',
                'badge_en' => 'Membership',
                'badge_class' => 'bg-teal',
                'icon' => 'fa-regular fa-id-card',
                'sort_order' => 5,
            ],
            [
                'name_bn' => 'কমিটি সংক্রান্ত',
                'name_en' => 'Committee Related',
                'badge_bn' => 'কমিটি',
                'badge_en' => 'Committee',
                'badge_class' => 'bg-blue',
                'icon' => 'fa-solid fa-users-gear',
                'sort_order' => 6,
            ],
            [
                'name_bn' => 'আর্থিক নির্দেশনা',
                'name_en' => 'Financial Instruction',
                'badge_bn' => 'আর্থিক',
                'badge_en' => 'Financial',
                'badge_class' => 'bg-gold',
                'icon' => 'fa-solid fa-coins',
                'sort_order' => 7,
            ],
            [
                'name_bn' => 'অনুষ্ঠান ও কর্মসূচি',
                'name_en' => 'Events and Programs',
                'badge_bn' => 'অনুষ্ঠান',
                'badge_en' => 'Events',
                'badge_class' => 'bg-orange',
                'icon' => 'fa-regular fa-calendar-check',
                'sort_order' => 8,
            ],
            [
                'name_bn' => 'অন্যান্য',
                'name_en' => 'Others',
                'badge_bn' => 'অন্যান্য',
                'badge_en' => 'Others',
                'badge_class' => 'bg-gray',
                'icon' => 'fa-solid fa-ellipsis',
                'sort_order' => 9,
            ],
        ];

        foreach ($categories as $category) {
            CentralInstructionCategory::create([...$category, 'is_active' => true]);
        }
    }
}
