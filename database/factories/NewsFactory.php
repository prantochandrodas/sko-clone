<?php

namespace Database\Factories;

use App\Models\News;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title_bn' => 'শিক্ষক কর্মচারী কল্যাণ কার্যক্রম নিয়ে কেন্দ্রীয় সভা',
            'title_en' => 'Central meeting on teacher employee welfare activities',
            'subtitle_bn' => 'শিক্ষক কর্মচারীদের অধিকার ও কল্যাণ বিষয়ে আলোচনা',
            'subtitle_en' => 'Discussion on the rights and welfare of teachers and employees',
            'description_bn' => '<p>শিক্ষক কর্মচারীদের অধিকার, পেশাগত উন্নয়ন ও কল্যাণমূলক কার্যক্রম নিয়ে আলোচনা করা হয়।</p>',
            'description_en' => '<p>Teachers and educational employees discussed their rights, professional development and welfare activities.</p>',
            'image_path' => 'assets/frontend/sko/assets/images/meeting.jpg',
            'published_date' => today()->toDateString(),
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
