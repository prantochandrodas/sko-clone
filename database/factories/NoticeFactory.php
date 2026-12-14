<?php

namespace Database\Factories;

use App\Models\Notice;
use App\Models\NoticeCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notice>
 */
class NoticeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'notice_category_id' => NoticeCategory::factory(),
            'organization_id' => null,
            'title_bn' => 'কেন্দ্রীয় সম্মেলন ২০২৬ অংশগ্রহণ সংক্রান্ত নির্দেশনা',
            'title_en' => 'Instructions on Participating in Central Conference 2026',
            'circular_no' => 'SKO/Notice-128/2026',
            'description_bn' => '<p>শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর কেন্দ্রীয় নির্দেশনা অনুযায়ী সকল জেলা ও উপজেলা কমিটিকে অংশগ্রহণের অনুরোধ করা হলো।</p>',
            'description_en' => '<p>All district and upazila committees are requested to participate as per the central directive of SKO.</p>',
            'file_path' => 'assets/frontend/sko/assets/pdf/annual-activity-report.pdf',
            'published_date' => today()->toDateString(),
            'is_important' => false,
            'is_new' => true,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
