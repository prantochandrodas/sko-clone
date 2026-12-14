<?php

namespace Database\Seeders;

use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;

class ChairmanPageSeeder extends Seeder
{
    public function run(): void
    {
        if (WebsiteItem::where('type', 'chairman')->exists()) {
            return;
        }
        $items = json_decode(<<<'JSON'
[
    {
        "type": "chairman",
        "title_bn": "চেয়ারম্যানের বাণী",
        "title_en": "Chairman's Message",
        "subtitle_bn": "শিক্ষক, কর্মচারী ও শিক্ষা প্রতিষ্ঠানের কল্যাণে ঐক্য, সংহতি ও সমন্বিত অগ্রযাত্রা",
        "subtitle_en": "Unity, solidarity and coordinated progress for the welfare of teachers, employees and educational institutions",
        "image_path": "assets/frontend/sko/assets/images/hero-banner.jpg",
        "settings": {
            "group": "hero"
        },
        "sort_order": 1,
        "is_active": true
    },
    {
        "type": "chairman",
        "title_bn": "অধ্যক্ষ মো: সেলিম ভূইয়া",
        "title_en": "Principal Md. Selim Bhuiyan",
        "subtitle_bn": "চেয়ারম্যান",
        "subtitle_en": "Chairman",
        "image_path": "assets/frontend/sko/assets/images/leader-01.jpg",
        "settings": {
            "group": "profile",
            "organization_bn": "শিক্ষক কর্মচারী ঐক্য জোট (SKO)",
            "organization_en": "Teacher Employee Unity Alliance (SKO)"
        },
        "sort_order": 2,
        "is_active": true
    },
    {
        "type": "chairman",
        "title_bn": "শিক্ষাবিদ ও গবেষক",
        "title_en": "Educationist and researcher",
        "icon": "fa-graduation-cap",
        "settings": {
            "group": "highlight",
            "icon_style": "solid"
        },
        "sort_order": 3,
        "is_active": true
    },
    {
        "type": "chairman",
        "title_bn": "সাবেক অধ্যক্ষ, ঢাকা সরকারি কলেজ",
        "title_en": "Former Principal, Dhaka Government College",
        "icon": "fa-building-columns",
        "settings": {
            "group": "highlight",
            "icon_style": "solid"
        },
        "sort_order": 4,
        "is_active": true
    },
    {
        "type": "chairman",
        "title_bn": "শিক্ষা, মানবসম্পদ ও নীতিনির্ধারণে দীর্ঘ অভিজ্ঞতা",
        "title_en": "Long experience in education, human resources and policy making",
        "icon": "fa-users-gear",
        "settings": {
            "group": "highlight",
            "icon_style": "solid"
        },
        "sort_order": 5,
        "is_active": true
    },
    {
        "type": "chairman",
        "title_bn": "শিক্ষক-কর্মচারী ঐক্য ও অধিকার আন্দোলনের অগ্রণী ব্যক্তিত্ব",
        "title_en": "Leading figure in the teacher-employee unity and rights movement",
        "icon": "fa-hand-holding-heart",
        "settings": {
            "group": "highlight",
            "icon_style": "solid"
        },
        "sort_order": 6,
        "is_active": true
    },
    {
        "type": "chairman",
        "title_bn": "চেয়ারম্যানের বাণী",
        "title_en": "Chairman's Message",
        "subtitle_bn": "শিক্ষক ও কর্মচারীদের ঐক্যই একটি শক্তিশালী, মানসম্মত ও মানবিক শিক্ষা ব্যবস্থার মূল ভিত্তি।",
        "subtitle_en": "The unity of teachers and employees is the true foundation of a strong, quality and humane education system.",
        "settings": {
            "group": "message",
            "body_bn": "প্রিয় শিক্ষক, কর্মচারী ও সম্মানিত সহকর্মীবৃন্দ,\n\nশিক্ষক কর্মচারী ঐক্য জোট (SKO) শিক্ষা-সম্পর্কিত সকল শ্রেণি-পেশার মানুষের ন্যায্য অধিকার, পেশাগত মর্যাদা ও সার্বিক কল্যাণ নিশ্চিত করতে কাজ করে যাচ্ছে। শিক্ষা প্রতিষ্ঠানের শিক্ষক, কর্মচারী ও সংশ্লিষ্ট সকলের ঐক্য, সংহতি ও সমন্বিত উদ্যোগের মাধ্যমে আমরা একটি গণতান্ত্রিক, অন্তর্ভুক্তিমূলক ও উন্নত শিক্ষা-পরিবেশ গড়ে তুলতে বদ্ধপরিকর।\n\nআমাদের লক্ষ্য শুধু অধিকার আদায় নয়, বরং পেশাগত উন্নয়ন, দক্ষতা বৃদ্ধি, সামাজিক নিরাপত্তা, কল্যাণমুখী উদ্যোগ, গবেষণা ও নীতি-সংলাপে সক্রিয় ভূমিকা রাখা। কেন্দ্রীয় সংগঠন হিসেবে SKO বিভিন্ন সহযোগী সংগঠনকে একত্রিত করে সারাদেশে একটি শক্তিশালী ও সুসংগঠিত নেটওয়ার্ক গড়ে তুলেছে, যা শিক্ষক-সমাজের কণ্ঠস্বরকে জাতীয় পর্যায়ে শক্তিশালীভাবে উপস্থাপন করছে।\n\nআমি বিশ্বাস করি, আমাদের সমন্বিত প্রয়াসে শিক্ষার মানোন্নয়ন, শিক্ষা প্রতিষ্ঠানের সুরক্ষা এবং শিক্ষক-কর্মচারীদের মর্যাদা ও কল্যাণ নিশ্চিত করা সম্ভব। আসুন, আমরা সকলে সংগঠনের নীতিমালা মেনে ঐক্যবদ্ধভাবে কাজ করি এবং আমাদের প্রিয় সংগঠন SKO-কে আরও শক্তিশালী, গতিশীল ও কার্যকর করে তুলি।\n\nসবাইকে আন্তরিক শুভেচ্ছা ও সহযোগিতার জন্য ধন্যবাদ।",
            "body_en": "Dear teachers, educational employees and respected colleagues,\n\nTeacher Employee Unity Alliance (SKO) is working tirelessly to ensure the legitimate rights, professional dignity and overall welfare of all professionals connected to education. Through the unity, solidarity and coordinated initiatives of teachers, staff and stakeholders across educational institutions, we are committed to building a democratic, inclusive and progressive educational environment.\n\nOur goal is not limited to securing rights alone, but also to playing an active role in professional development, skill enhancement, social security, welfare initiatives, research and policy dialogue. As a central organization, SKO has brought together associate organizations to build a strong and well-organized nationwide network that powerfully represents the voice of the teaching community at the national level.\n\nI believe that through our collective efforts it is possible to improve education quality, safeguard educational institutions and ensure the dignity and welfare of teachers and employees. Let us all abide by the principles of our organization, work unitedly and make our beloved SKO stronger, more dynamic and more effective.\n\nHeartfelt greetings and thanks to everyone for your cooperation."
        },
        "sort_order": 7,
        "is_active": true
    },
    {
        "type": "chairman",
        "title_bn": "মহাসচিবের বাণী",
        "title_en": "Secretary General's Message",
        "subtitle_bn": "পরবর্তী বাণী",
        "subtitle_en": "Next message",
        "link": "/secretary-general",
        "icon": "fa-user-tie",
        "settings": {
            "group": "next",
            "icon_style": "solid"
        },
        "sort_order": 8,
        "is_active": true
    }
]
JSON, true, 512, JSON_THROW_ON_ERROR);
        foreach ($items as $item) {
            WebsiteItem::create($item);
        }
    }
}
