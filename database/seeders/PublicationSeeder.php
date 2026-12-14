<?php

namespace Database\Seeders;

use App\Models\Publication;
use App\Models\PublicationCategory;
use Illuminate\Database\Seeder;

class PublicationSeeder extends Seeder
{
    public function run(): void
    {
        if (Publication::query()->exists()) {
            return;
        }

        $categories = PublicationCategory::query()->pluck('id', 'name_en');
        $fallbackCategoryId = PublicationCategory::query()->value('id');

        $records = [
            [
                'publication_category_id' => $categories->get('Regular Newspaper', $fallbackCategoryId),
                'title_bn' => 'SKO বার্তা',
                'title_en' => 'SKO Barta',
                'subtitle_bn' => 'কেন্দ্রীয় মাসিক সংবাদপত্র',
                'subtitle_en' => 'Central Monthly Newspaper',
                'description_bn' => '<p>SKO-এর কার্যক্রম, সংগঠনসমূহের আপডেট, নীতি-নির্দেশনা, শিক্ষা বিষয়ক বিশ্লেষণ ও সদস্যদের মতামত নিয়ে নিয়মিত প্রকাশিত মাসিক পত্রিকা।</p>',
                'description_en' => '<p>Regular monthly publication covering SKO activities, affiliate updates, policy directives, educational analysis, and member perspectives.</p>',
                'issue_info_bn' => '৩য় বর্ষ, ১০ম সংখ্যা',
                'issue_info_en' => 'Vol. 3, Issue 10',
                'cover_image_path' => 'assets/frontend/sko/assets/images/meeting.jpg',
                'file_path' => 'assets/frontend/sko/assets/pdf/annual-activity-report.pdf',
                'file_size_label' => '12.8 MB',
                'published_date' => '2026-10-15',
                'download_count' => 145,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'publication_category_id' => $categories->get('Regular Newspaper', $fallbackCategoryId),
                'title_bn' => 'SKO বার্তা (সেপ্টেম্বর ২০২৬)',
                'title_en' => 'SKO Barta (September 2026)',
                'subtitle_bn' => 'মাসিক কেন্দ্রীয় মুখপত্র',
                'subtitle_en' => 'Monthly Central Bulletin',
                'description_bn' => '<p>সেপ্টেম্বর ২০২৬ সংখ্যায় সারাদেশের শিক্ষক-কর্মচারী সমাবেশ, বেতন-ভাতা ও কল্যাণ তহবিল সংক্রান্ত প্রতিবেদন প্রকাশিত হয়েছে।</p>',
                'description_en' => '<p>The September 2026 edition covers nationwide teacher-employee assemblies, pay scale updates, and welfare fund reports.</p>',
                'issue_info_bn' => '৩য় বর্ষ, ৯ম সংখ্যা',
                'issue_info_en' => 'Vol. 3, Issue 9',
                'cover_image_path' => 'assets/frontend/sko/assets/images/hero-01.png',
                'file_path' => 'assets/frontend/sko/assets/pdf/service-guide.pdf',
                'file_size_label' => '11.2 MB',
                'published_date' => '2026-09-20',
                'download_count' => 260,
                'is_featured' => false,
                'sort_order' => 2,
            ],
            [
                'publication_category_id' => $categories->get('Special Issue', $fallbackCategoryId),
                'title_bn' => 'শিক্ষা ও সমাজ',
                'title_en' => 'Education & Society',
                'subtitle_bn' => 'শিক্ষক-কর্মচারী অধিকার বিশেষ সংখ্যা',
                'subtitle_en' => 'Special Issue on Teacher-Employee Rights',
                'description_bn' => '<p>শিক্ষা ব্যবস্থার মানোন্নয়ন, শিক্ষক ও কর্মচারীদের মর্যাদা ও সামাজিক নিরাপত্তা বিষয়ক প্রবন্ধ সংকলন।</p>',
                'description_en' => '<p>Collection of essays on improving education quality, teacher dignity, and social protection for educational staff.</p>',
                'issue_info_bn' => 'বিশেষ সংখ্যা',
                'issue_info_en' => 'Special Issue',
                'cover_image_path' => 'assets/frontend/sko/assets/images/hero-02.png',
                'file_path' => 'assets/frontend/sko/assets/pdf/sko-constitution.pdf',
                'file_size_label' => '15.8 MB',
                'published_date' => '2026-09-05',
                'download_count' => 210,
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'publication_category_id' => $categories->get('Research & Reports', $fallbackCategoryId),
                'title_bn' => 'গবেষণা প্রতিবেদন ২০২৬',
                'title_en' => 'Research Report 2026',
                'subtitle_bn' => 'বেসরকারি শিক্ষক-কর্মচারী কল্যাণ সমীক্ষা',
                'subtitle_en' => 'Non-Government Teacher Welfare Survey',
                'description_bn' => '<p>বাংলাদেশের বিভিন্ন শিক্ষা প্রতিষ্ঠানের শিক্ষক ও কর্মচারীদের কল্যাণ, অবসর সুবিধা ও কর্মপরিবেশ নিয়ে গবেষণা প্রতিবেদন।</p>',
                'description_en' => '<p>Survey report on welfare benefits, retirement support, and workplace conditions of teachers and staff across Bangladesh.</p>',
                'issue_info_bn' => '২০২৬',
                'issue_info_en' => '2026',
                'cover_image_path' => 'assets/frontend/sko/assets/images/campaign-video.jpg',
                'file_path' => 'assets/frontend/sko/assets/pdf/annual-activity-report.pdf',
                'file_size_label' => '9.4 MB',
                'published_date' => '2026-08-18',
                'download_count' => 130,
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'publication_category_id' => $categories->get('Annual Publications', $fallbackCategoryId),
                'title_bn' => 'SKO বার্ষিক প্রকাশনা ২০২৫',
                'title_en' => 'SKO Annual Publication 2025',
                'subtitle_bn' => 'বার্ষিক কার্যক্রম ও স্মরণিকা',
                'subtitle_en' => 'Annual Activities & Souvenir',
                'description_bn' => '<p>SKO ও সহযোগী সংগঠনগুলোর বার্ষিক সম্মেলন, কল্যাণমূলক প্রকল্প এবং সাংগঠনিক অর্জনের পূর্ণাঙ্গ বার্ষিক প্রকাশনা।</p>',
                'description_en' => '<p>Comprehensive annual publication highlighting conferences, welfare initiatives, and organizational milestones of SKO.</p>',
                'issue_info_bn' => 'বার্ষিক প্রকাশনা ২০২৫',
                'issue_info_en' => 'Annual Issue 2025',
                'cover_image_path' => 'assets/frontend/sko/assets/images/hero-03.png',
                'file_path' => 'assets/frontend/sko/assets/pdf/annual-activity-report.pdf',
                'file_size_label' => '22.4 MB',
                'published_date' => '2025-12-20',
                'download_count' => 195,
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'publication_category_id' => $categories->get('Policies & Guides', $fallbackCategoryId),
                'title_bn' => 'প্রশিক্ষণ ও সদস্য সেবা গাইড',
                'title_en' => 'Training & Member Service Guide',
                'subtitle_bn' => 'শিক্ষক প্রশিক্ষণ ও কল্যাণ সেবা নির্দেশিকা',
                'subtitle_en' => 'Teacher Training & Welfare Service Handbook',
                'description_bn' => '<p>নতুন সদস্য নিবন্ধন, পরিচয়পত্র যাচাই এবং কল্যাণ তহবিল থেকে সহায়তা গ্রহণের ধাপসমূহ নিয়ে প্রস্তুত গাইড।</p>',
                'description_en' => '<p>Step-by-step handbook for member registration, ID card verification, and welfare fund assistance procedures.</p>',
                'issue_info_bn' => 'নীতিমালা ও গাইড',
                'issue_info_en' => 'Policy & Guide',
                'cover_image_path' => 'assets/frontend/sko/assets/images/hero-audience.jpg',
                'file_path' => 'assets/frontend/sko/assets/pdf/member-registration-guide.pdf',
                'file_size_label' => '6.5 MB',
                'published_date' => '2026-07-10',
                'download_count' => 115,
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'publication_category_id' => $categories->get('Monthly Magazine', $fallbackCategoryId),
                'title_bn' => 'শিক্ষক কণ্ঠস্বর সাময়িকী',
                'title_en' => 'Teachers Voice Magazine',
                'subtitle_bn' => 'মাসিক শিক্ষা ও সাহিত্য সাময়িকী',
                'subtitle_en' => 'Monthly Education & Literature Magazine',
                'description_bn' => '<p>শিক্ষক ও শিক্ষা-কর্মীদের সৃজনশীল লেখা, অভিজ্ঞতা বিনিময় এবং শ্রেণিকক্ষের উদ্ভাবনী উদ্যোগের মাসিক সংকলন।</p>',
                'description_en' => '<p>Monthly magazine showcasing creative writing, shared experiences, and classroom innovations by teachers and staff.</p>',
                'issue_info_bn' => '২য় বর্ষ, ৬ষ্ঠ সংখ্যা',
                'issue_info_en' => 'Vol. 2, Issue 6',
                'cover_image_path' => 'assets/frontend/sko/assets/images/member-oath.png',
                'file_path' => 'assets/frontend/sko/assets/pdf/service-guide.pdf',
                'file_size_label' => '8.9 MB',
                'published_date' => '2026-06-15',
                'download_count' => 98,
                'is_featured' => false,
                'sort_order' => 7,
            ],
        ];

        foreach ($records as $record) {
            Publication::query()->create([...$record, 'is_active' => true]);
        }
    }
}
