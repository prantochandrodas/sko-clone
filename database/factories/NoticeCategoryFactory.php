<?php

namespace Database\Factories;

use App\Models\NoticeCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NoticeCategory>
 */
class NoticeCategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name_bn' => 'কেন্দ্রীয় নির্দেশনা',
            'name_en' => 'Central Instructions',
            'badge_bn' => 'কেন্দ্রীয়',
            'badge_en' => 'Central',
            'badge_class' => 'badge-central',
            'icon' => 'fa-solid fa-landmark',
            'sort_order' => 1,
            'is_active' => true,
        ];
    }
}
