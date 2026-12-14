<?php

namespace Database\Factories;

use App\Models\PublicationCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PublicationCategory>
 */
class PublicationCategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name_bn' => 'নিয়মিত পত্রিকা',
            'name_en' => 'Regular Newspaper',
            'icon' => 'fa-regular fa-newspaper',
            'color_class' => 'bg-blue',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
