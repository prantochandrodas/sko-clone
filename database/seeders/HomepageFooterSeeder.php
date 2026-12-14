<?php

namespace Database\Seeders;

use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;

class HomepageFooterSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            'service' => [
                ['title_bn' => 'প্রশিক্ষণ ও উন্নয়ন', 'title_en' => 'Training and development', 'subtitle_bn' => 'কর্মশালা ও কোর্স', 'subtitle_en' => 'Workshops and courses', 'icon' => 'fa-graduation-cap', 'settings' => ['color' => 'green', 'body_bn' => 'শিক্ষক কর্মচারীদের পেশাগত দক্ষতা উন্নয়নে প্রশিক্ষণ ও কর্মশালার তথ্য', 'body_en' => 'Training and workshop information for the professional development of teachers and educational employees.']],
                ['title_bn' => 'কল্যাণ সুবিধা', 'title_en' => 'Welfare benefits', 'subtitle_bn' => 'সহায়তা ও অনুদান', 'subtitle_en' => 'Support and grants', 'icon' => 'fa-hand-holding-heart', 'settings' => ['color' => 'pink', 'body_bn' => 'শিক্ষক কর্মচারীদের কল্যাণ সহায়তা ও অনুদানের তথ্য', 'body_en' => 'Information about welfare support and grants for teachers and educational employees.']],
                ['title_bn' => 'চাকরি ও সুযোগ', 'title_en' => 'Jobs and opportunities', 'subtitle_bn' => 'নতুন পদ ও সুযোগ', 'subtitle_en' => 'New posts and opportunities', 'icon' => 'fa-briefcase', 'settings' => ['color' => 'cyan']],
                ['title_bn' => 'গবেষণা ও প্রকাশনা', 'title_en' => 'Research and publications', 'subtitle_bn' => 'জার্নাল ও প্রতিবেদন', 'subtitle_en' => 'Journals and reports', 'icon' => 'fa-book-open', 'settings' => ['color' => 'purple']],
                ['title_bn' => 'সদস্য সহায়তা', 'title_en' => 'Member support', 'subtitle_bn' => 'প্রশ্ন ও সমাধান', 'subtitle_en' => 'Questions and support', 'icon' => 'fa-users-rectangle', 'link' => '/contact', 'settings' => ['color' => 'indigo']],
                ['title_bn' => 'ফরম ও ডকুমেন্ট', 'title_en' => 'Forms and documents', 'subtitle_bn' => 'ডাউনলোড ও আবেদন', 'subtitle_en' => 'Downloads and applications', 'icon' => 'fa-folder-open', 'settings' => ['color' => 'mint']],
            ],
            'leader' => [
                ['title_bn' => 'অধ্যক্ষ মো: সেলিম ভূইয়া', 'title_en' => 'Principal Md. Selim Bhuiyan', 'subtitle_bn' => 'চেয়ারম্যান', 'subtitle_en' => 'Chairman', 'image_path' => 'assets/frontend/sko/assets/images/leader-01.jpg', 'settings' => ['organization_bn' => 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)', 'organization_en' => 'Teacher Employee Unity Alliance (SKO)', 'body_bn' => 'শিক্ষক কর্মচারীদের অধিকার, মর্যাদা ও কল্যাণে দীর্ঘদিন ধরে নেতৃত্ব দিয়ে আসছেন', 'body_en' => 'Working for the rights, dignity and welfare of teachers and educational employees.']],
                ['title_bn' => 'মো. জাকির হোসেন', 'title_en' => 'Md. Zakir Hossain', 'subtitle_bn' => 'মহাসচিব', 'subtitle_en' => 'Secretary General', 'image_path' => 'assets/frontend/sko/assets/images/leader-02.jpg', 'settings' => ['organization_bn' => 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)', 'organization_en' => 'Teacher Employee Unity Alliance (SKO)', 'body_bn' => 'সংগঠনের কেন্দ্রীয় কার্যক্রম সমন্বয় ও সদস্যদের সেবা নিশ্চিত করতে কাজ করছেন', 'body_en' => 'Coordinating central organizational activities and services for members.']],
            ],
            'campaign' => [['title_bn' => 'শিক্ষার মান উন্নয়ন ও শিক্ষক সম্পদের অধিকার নিয়ে আমাদের পথচলা', 'title_en' => 'Our journey for education quality and teachers rights', 'link' => 'https://www.youtube.com/watch?v=PjuASVdQlR8', 'image_path' => 'assets/frontend/sko/assets/images/campaign-video.jpg', 'settings' => ['duration' => '03:26']]],
            'footer' => [['title_bn' => 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)', 'title_en' => 'Teacher Employee Unity Alliance (SKO)', 'subtitle_bn' => 'কেন্দ্রীয় সংগঠন ও সমন্বিত ব্যবস্থাপনা', 'subtitle_en' => 'Central organization and integrated management', 'image_path' => 'assets/frontend/sko/assets/images/white-logo.png', 'settings' => ['body_bn' => 'শিক্ষক, কর্মচারী ও শিক্ষা প্রতিষ্ঠানসমূহের অধিকার, মর্যাদা, পেশাগত উন্নয়ন ও কল্যাণে ঐক্যবদ্ধ একটি প্ল্যাটফর্ম', 'body_en' => 'A united platform for the rights, dignity, professional development and welfare of teachers, employees and educational institutions.', 'address_bn' => 'কেন্দ্রীয় কার্যালয়, ঢাকা, বাংলাদেশ', 'address_en' => 'Central office, Dhaka, Bangladesh', 'phone' => '+880 1700-000000', 'email' => 'info@sko.org.bd', 'website' => 'https://www.sko.org.bd', 'copyright_bn' => 'শিক্ষক কর্মচারী ঐক্য জোট (SKO) সর্বস্বত্ব সংরক্ষিত', 'copyright_en' => 'Teacher Employee Unity Alliance (SKO). All rights reserved.']]],
            'footer-link' => [
                ['title_bn' => 'SKO পরিচিতি', 'title_en' => 'About SKO', 'link' => '/about', 'settings' => ['group' => 'quick']],
                ['title_bn' => 'সহযোগী সংগঠন', 'title_en' => 'Associate organizations', 'link' => '/associate-orgs', 'settings' => ['group' => 'quick']],
                ['title_bn' => 'সদস্য নিবন্ধন', 'title_en' => 'Member registration', 'link' => '/registration', 'settings' => ['group' => 'quick']],
                ['title_bn' => 'সদস্য যাচাই', 'title_en' => 'Member verification', 'link' => '/verify-member', 'settings' => ['group' => 'quick']],
                ['title_bn' => 'গঠনতন্ত্র', 'title_en' => 'Constitution', 'link' => '/constitution', 'settings' => ['group' => 'important']],
                ['title_bn' => 'নীতিমালা', 'title_en' => 'Guidelines', 'link' => '/guidelines', 'settings' => ['group' => 'important']],
                ['title_bn' => 'প্রেস রিলিজ', 'title_en' => 'Press releases', 'link' => '/news', 'settings' => ['group' => 'important']],
                ['title_bn' => 'সেবা সমূহ', 'title_en' => 'Member services', 'link' => '/member-services', 'settings' => ['group' => 'important']],
            ],
        ];
        foreach ($groups as $type => $items) {
            if (WebsiteItem::where('type', $type)->exists()) {
                continue;
            }
            foreach ($items as $index => $item) {
                WebsiteItem::create(['type' => $type, 'sort_order' => $index + 1, 'is_active' => true, ...$item]);
            }
        }
    }
}
