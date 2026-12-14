<?php

namespace Database\Seeders;

use App\Models\NoticeCategory;
use Illuminate\Database\Seeder;

class NoticeCategorySeeder extends Seeder
{
    public function run(): void
    {
        if (NoticeCategory::query()->exists()) {
            return;
        }

        $categories = [
            [
                'name_bn' => 'কেন্দ্রীয় নির্দেশনা',
                'name_en' => 'Central Instructions',
                'badge_bn' => 'কেন্দ্রীয়',
                'badge_en' => 'Central',
                'badge_class' => 'badge-central',
                'icon' => 'fa-solid fa-landmark',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name_bn' => 'কমিটি সংক্রান্ত',
                'name_en' => 'Committee Related',
                'badge_bn' => 'কমিটি',
                'badge_en' => 'Committee',
                'badge_class' => 'badge-committee',
                'icon' => 'fa-solid fa-users',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name_bn' => 'সদস্য সংক্রান্ত',
                'name_en' => 'Member Related',
                'badge_bn' => 'সদস্য',
                'badge_en' => 'Member',
                'badge_class' => 'badge-member',
                'icon' => 'fa-regular fa-id-card',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name_bn' => 'অনুষ্ঠান ও সভা',
                'name_en' => 'Events & Meetings',
                'badge_bn' => 'সভা',
                'badge_en' => 'Meeting',
                'badge_class' => 'badge-meeting',
                'icon' => 'fa-regular fa-calendar-check',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name_bn' => 'নিবন্ধন ও নবায়ন',
                'name_en' => 'Registration & Renewal',
                'badge_bn' => 'নিবন্ধন',
                'badge_en' => 'Registration',
                'badge_class' => 'badge-member',
                'icon' => 'fa-solid fa-arrows-rotate',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name_bn' => 'নীতি ও নীতিমালা',
                'name_en' => 'Policies & Guidelines',
                'badge_bn' => 'নীতিমালা',
                'badge_en' => 'Policy',
                'badge_class' => 'badge-central',
                'icon' => 'fa-solid fa-book-open',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name_bn' => 'প্রশিক্ষণ ও কর্মশালা',
                'name_en' => 'Training & Workshops',
                'badge_bn' => 'প্রশিক্ষণ',
                'badge_en' => 'Training',
                'badge_class' => 'badge-training',
                'icon' => 'fa-solid fa-chalkboard-user',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'name_bn' => 'অন্যান্য',
                'name_en' => 'Others',
                'badge_bn' => 'অন্যান্য',
                'badge_en' => 'Others',
                'badge_class' => 'badge-committee',
                'icon' => 'fa-solid fa-ellipsis',
                'sort_order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            NoticeCategory::create($category);
        }
    }
}
