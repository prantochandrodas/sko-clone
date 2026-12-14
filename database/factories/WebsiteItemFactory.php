<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class WebsiteItemFactory extends Factory
{
    public function definition(): array
    {
        return ['type' => 'shortcut', 'title_bn' => 'শিক্ষক কল্যাণ সহায়তা', 'title_en' => 'Teacher welfare support', 'subtitle_bn' => 'সদস্য সহায়তা', 'subtitle_en' => 'Member support', 'link' => '/contact', 'icon' => 'fa-headset', 'sort_order' => 0, 'is_active' => true];
    }
}
