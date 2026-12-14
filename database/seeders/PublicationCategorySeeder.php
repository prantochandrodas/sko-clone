<?php

namespace Database\Seeders;

use App\Models\PublicationCategory;
use Illuminate\Database\Seeder;

class PublicationCategorySeeder extends Seeder
{
    public function run(): void
    {
        if (PublicationCategory::query()->exists()) {
            return;
        }

        $categories = [
            ['name_bn' => 'নিয়মিত পত্রিকা', 'name_en' => 'Regular Newspaper', 'icon' => 'fa-regular fa-newspaper', 'color_class' => 'bg-blue', 'sort_order' => 1],
            ['name_bn' => 'মাসিক ম্যাগাজিন', 'name_en' => 'Monthly Magazine', 'icon' => 'fa-regular fa-book-open', 'color_class' => 'bg-purple', 'sort_order' => 2],
            ['name_bn' => 'বিশেষ সংখ্যা', 'name_en' => 'Special Issue', 'icon' => 'fa-solid fa-star', 'color_class' => 'bg-green', 'sort_order' => 3],
            ['name_bn' => 'গবেষণা ও প্রতিবেদন', 'name_en' => 'Research & Reports', 'icon' => 'fa-solid fa-magnifying-glass-chart', 'color_class' => 'bg-orange', 'sort_order' => 4],
            ['name_bn' => 'নীতিমালা ও গাইড', 'name_en' => 'Policies & Guides', 'icon' => 'fa-regular fa-file-lines', 'color_class' => 'bg-red', 'sort_order' => 5],
            ['name_bn' => 'বার্ষিক প্রকাশনা', 'name_en' => 'Annual Publications', 'icon' => 'fa-regular fa-calendar-days', 'color_class' => 'bg-indigo', 'sort_order' => 6],
            ['name_bn' => 'অন্যান্য প্রকাশনা', 'name_en' => 'Other Publications', 'icon' => 'fa-solid fa-box-archive', 'color_class' => 'bg-blue', 'sort_order' => 7],
        ];

        foreach ($categories as $category) {
            PublicationCategory::query()->create([...$category, 'is_active' => true]);
        }
    }
}
