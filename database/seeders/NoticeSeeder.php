<?php

namespace Database\Seeders;

use App\Models\Notice;
use App\Models\NoticeCategory;
use Illuminate\Database\Seeder;

class NoticeSeeder extends Seeder
{
    public function run(): void
    {
        if (Notice::query()->exists()) {
            return;
        }

        $categories = NoticeCategory::query()->pluck('id', 'name_en');

        $items = [
            [
                'notice_category_id' => $categories->get('Central Instructions'),
                'title_bn' => 'কেন্দ্রীয় সম্মেলন ২০২৬ অংশগ্রহণ সংক্রান্ত নির্দেশনা',
                'title_en' => 'Instructions on Participating in Central Conference 2026',
                'circular_no' => 'SKO/Notice-128/2026',
                'description_bn' => '<p>শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর কেন্দ্রীয় সম্মেলন ২০২৬-এ অংশগ্রহণের জন্য সকল জেলা, মহানগর ও উপজেলা কমিটির প্রতিনিধিদের নির্ধারিত সময়ের মধ্যে নিবন্ধন সম্পন্ন করার নির্দেশনা প্রদান করা হলো।</p>',
                'description_en' => '<p>Representatives of all district, metropolitan and upazila committees are instructed to complete registration within the scheduled deadline to join the SKO Central Conference 2026.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/annual-activity-report.pdf',
                'published_date' => today()->subDays(1)->toDateString(),
                'is_important' => true,
                'is_new' => true,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'notice_category_id' => $categories->get('Committee Related'),
                'title_bn' => 'বিভাগীয় কমিটি পুনর্গঠন সংক্রান্ত বিজ্ঞপ্তি',
                'title_en' => 'Notice on Reorganization of Divisional Committees',
                'circular_no' => 'SKO/Notice-127/2026',
                'description_bn' => '<p>সাংগঠনিক গতিশীলতা বৃদ্ধির লক্ষ্যে সকল বিভাগীয় কমিটির পূর্ণাঙ্গ তালিকা ও প্রস্তাবনা কেন্দ্রীয় দপ্তরে প্রেরণের অনুরোধ করা হলো।</p>',
                'description_en' => '<p>To strengthen organizational activities, divisional committees are requested to submit complete lists and proposals to the central office.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/sko-constitution.pdf',
                'published_date' => today()->subDays(3)->toDateString(),
                'is_important' => false,
                'is_new' => false,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'notice_category_id' => $categories->get('Member Related'),
                'title_bn' => 'সদস্য নবায়ন (২০২৭) কার্যক্রম শুরু',
                'title_en' => 'Membership Renewal (2027) Program Begins',
                'circular_no' => 'SKO/Notice-126/2026',
                'description_bn' => '<p>সকল নিবন্ধিত শিক্ষক ও কর্মচারী সদস্যদের ২০২৭ শিক্ষাবর্ষের সদস্যপদ নবায়ন কার্যক্রম অনলাইন পোর্টালে শুরু হয়েছে।</p>',
                'description_en' => '<p>The 2027 membership renewal drive for all registered teacher and employee members has begun on the online portal.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/member-registration-guide.pdf',
                'published_date' => today()->subDays(5)->toDateString(),
                'is_important' => false,
                'is_new' => false,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'notice_category_id' => $categories->get('Training & Workshops'),
                'title_bn' => 'শিক্ষক প্রশিক্ষণ কর্মশালা আয়োজন সংক্রান্ত',
                'title_en' => 'Notice on Organizing Teacher Training Workshops',
                'circular_no' => 'SKO/Notice-125/2026',
                'description_bn' => '<p>জেলা পর্যায়ে শিক্ষক-কর্মচারীদের পেশাগত দক্ষতা উন্নয়নে প্রশিক্ষণ কর্মশালা আয়োজনের সময়সূচি প্রকাশ করা হলো।</p>',
                'description_en' => '<p>The schedule for district-level professional skill development training workshops for teachers and staff is hereby published.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/service-guide.pdf',
                'published_date' => today()->subDays(9)->toDateString(),
                'is_important' => false,
                'is_new' => false,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'notice_category_id' => $categories->get('Events & Meetings'),
                'title_bn' => 'বার্ষিক সাধারণ সভা (AGM) সংক্রান্ত নোটিশ',
                'title_en' => 'Notice Regarding Annual General Meeting (AGM)',
                'circular_no' => 'SKO/Notice-124/2026',
                'description_bn' => '<p>শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর বার্ষিক সাধারণ সভায় সংশ্লিষ্ট সকল প্রতিনিধি ও সহযোগী সংগঠনের নেতৃবৃন্দকে উপস্থিত থাকার অনুরোধ জানানো হলো।</p>',
                'description_en' => '<p>All concerned representatives and leaders of associate organizations are requested to attend the SKO Annual General Meeting.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/annual-activity-report.pdf',
                'published_date' => today()->subDays(12)->toDateString(),
                'is_important' => false,
                'is_new' => false,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'notice_category_id' => $categories->get('Registration & Renewal'),
                'title_bn' => 'বার্ষিক কর্মপরিকল্পনা ২০২৬-২৭ ও নিবন্ধন নির্দেশিকা',
                'title_en' => 'Annual Action Plan 2026-27 and Registration Guidelines',
                'circular_no' => 'SKO/Notice-123/2026',
                'description_bn' => '<p>আগামী অর্থবছরের সদস্য কল্যাণ কার্যক্রম ও নিবন্ধন প্রক্রিয়া সংক্রান্ত নির্দেশিকা প্রকাশ করা হয়েছে।</p>',
                'description_en' => '<p>Guidelines for upcoming member welfare programs and registration procedures have been published.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/member-registration-guide.pdf',
                'published_date' => today()->subDays(15)->toDateString(),
                'is_important' => false,
                'is_new' => false,
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'notice_category_id' => $categories->get('Policies & Guidelines'),
                'title_bn' => 'জেলা কমিটির সুনির্দিষ্ট তালিকা ও নীতিমালা',
                'title_en' => 'Specific List and Guidelines for District Committees',
                'circular_no' => 'SKO/Notice-122/2026',
                'description_bn' => '<p>জেলা ও উপজেলা কমিটির সাংগঠনিক কার্যক্রম পরিচালনার নীতিমালা ও হালনাগাদ তালিকা প্রকাশ করা হলো।</p>',
                'description_en' => '<p>Operational guidelines and updated directory for district and upazila committees are published.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/sko-constitution.pdf',
                'published_date' => today()->subDays(18)->toDateString(),
                'is_important' => false,
                'is_new' => false,
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'notice_category_id' => $categories->get('Others'),
                'title_bn' => 'সদস্য যাচাইকরণ নির্দেশনা',
                'title_en' => 'Member Verification Instructions',
                'circular_no' => 'SKO/Notice-121/2026',
                'description_bn' => '<p>ডিজিটাল পরিচয়পত্র ও সদস্য নম্বর যাচাই সংক্রান্ত হালনাগাদ নির্দেশনা সকল প্রতিষ্ঠানের জন্য উন্মুক্ত করা হয়েছে।</p>',
                'description_en' => '<p>Updated instructions for verifying digital identity cards and member numbers are now available for all institutions.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/service-guide.pdf',
                'published_date' => today()->subDays(22)->toDateString(),
                'is_important' => false,
                'is_new' => false,
                'sort_order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            Notice::create($item);
        }
    }
}
