<?php

namespace Database\Factories;

use App\Models\Publication;
use App\Models\PublicationCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Publication>
 */
class PublicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'publication_category_id' => PublicationCategory::factory(),
            'title_bn' => 'SKO বার্তা',
            'title_en' => 'SKO Barta',
            'subtitle_bn' => 'কেন্দ্রীয় মাসিক সংবাদপত্র',
            'subtitle_en' => 'Central Monthly Newspaper',
            'description_bn' => '<p>SKO-এর কার্যক্রম, সংগঠনসমূহের আপডেট, নীতি-নির্দেশনা, শিক্ষা বিষয়ক বিশ্লেষণ ও সদস্যদের মতামত নিয়ে নিয়মিত প্রকাশিত মাসিক পত্রিকা।</p>',
            'description_en' => '<p>Regular monthly publication covering SKO activities, affiliate updates, policy directives, educational analysis, and member opinions.</p>',
            'issue_info_bn' => '৩য় বর্ষ, ১০ম সংখ্যা',
            'issue_info_en' => 'Vol. 3, Issue 10',
            'cover_image_path' => 'assets/frontend/sko/assets/images/meeting.jpg',
            'file_path' => 'assets/frontend/sko/assets/pdf/annual-activity-report.pdf',
            'file_size_label' => '12.8 MB',
            'published_date' => today()->toDateString(),
            'download_count' => 25,
            'is_featured' => false,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
