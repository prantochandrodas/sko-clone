<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        if (News::query()->exists()) {
            return;
        }

        $image = 'assets/frontend/sko/assets/images/meeting.jpg';

        $items = [
            [
                'title_bn' => 'শিক্ষক কর্মচারী কল্যাণ কার্যক্রম নিয়ে কেন্দ্রীয় সভা',
                'title_en' => 'Central meeting on teacher employee welfare activities',
                'subtitle_bn' => 'শিক্ষক কর্মচারীদের অধিকার ও কল্যাণ বিষয়ে আলোচনা',
                'subtitle_en' => 'Discussion on the rights and welfare of teachers and employees',
                'description_bn' => '<p>শিক্ষক কর্মচারীদের অধিকার, পেশাগত উন্নয়ন ও কল্যাণমূলক কার্যক্রম নিয়ে আলোচনা করা হয়।</p>',
                'description_en' => '<p>Teachers and educational employees discussed their rights, professional development and welfare activities.</p>',
                'image_path' => $image,
                'published_date' => today()->subDays(1)->toDateString(),
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title_bn' => 'শিক্ষক কল্যাণ নীতিমালা বিষয়ে আলোচনা সভা',
                'title_en' => 'Discussion on teacher welfare policy',
                'subtitle_bn' => 'শিক্ষক-কর্মচারীদের পেশাগত মর্যাদা ও নীতিমালা পর্যালোচনা',
                'subtitle_en' => 'Review of teacher-employee professional dignity and welfare policy',
                'description_bn' => '<p>কেন্দ্রীয় পর্যায়ে শিক্ষক কল্যাণ নীতিমালা বিষয়ে বিস্তারিত আলোচনা ও সুপারিশ গৃহীত হয়েছে।</p>',
                'description_en' => '<p>Detailed discussions and recommendations were made at the central level regarding teacher welfare policy.</p>',
                'image_path' => $image,
                'published_date' => today()->subDays(3)->toDateString(),
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title_bn' => 'নতুন সদস্য নিবন্ধন প্রক্রিয়া শুরু',
                'title_en' => 'New membership registration begins',
                'subtitle_bn' => 'সারাদেশের শিক্ষক ও কর্মচারীদের জন্য অনলাইন সদস্য নিবন্ধন',
                'subtitle_en' => 'Online membership registration for teachers and employees across Bangladesh',
                'description_bn' => '<p>শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর অনলাইন সদস্য নিবন্ধন ও নবায়ন কার্যক্রম শুরু হয়েছে।</p>',
                'description_en' => '<p>Online membership registration and renewal for Teacher Employee Unity Alliance (SKO) has started.</p>',
                'image_path' => $image,
                'published_date' => today()->subDays(5)->toDateString(),
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            News::create($item);
        }
    }
}
