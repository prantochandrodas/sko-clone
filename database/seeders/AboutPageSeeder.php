<?php

namespace Database\Seeders;

use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;

class AboutPageSeeder extends Seeder
{
    public function run(): void
    {
        if (WebsiteItem::where('type', 'about')->exists()) {
            return;
        }
        $items = json_decode(<<<'JSON'
[
    {
        "type": "about",
        "title_bn": "সংগঠনের পরিচিতি",
        "title_en": "About SKO",
        "settings": {
            "group": "hero"
        },
        "sort_order": 1,
        "is_active": true,
        "subtitle_bn": "শিক্ষক, কর্মচারী ও শিক্ষা প্রতিষ্ঠানের অধিকার, মর্যাদা ও কল্যাণে ঐক্যবদ্ধ একটি জাতীয় প্ল্যাটফর্ম।",
        "subtitle_en": "A national platform for the rights, dignity and welfare of teachers, employees and educational institutions.",
        "image_path": "assets/frontend/sko/assets/images/hero-banner.jpg"
    },
    {
        "type": "about",
        "title_bn": "শিক্ষক কর্মচারী ঐক্য জোট (SKO)",
        "title_en": "Teacher Employee Unity Alliance (SKO)",
        "settings": {
            "group": "intro",
            "body_bn": "শিক্ষক কর্মচারী ঐক্য জোট (SKO) হচ্ছে বাংলাদেশের শিক্ষক, প্রধান শিক্ষক, সহকারী শিক্ষক, কর্মচারীসহ সকল শ্রেণির শিক্ষা সংশ্লিষ্টদের একটি জাতীয় ঐক্যবদ্ধ প্ল্যাটফর্ম। শিক্ষা খাতের সার্বিক উন্নয়ন, শিক্ষকদের পেশাগত মর্যাদা প্রতিষ্ঠা, ন্যায্য অধিকার নিশ্চিত করা এবং শিক্ষা প্রতিষ্ঠানসমূহের উন্নয়নে সমন্বিতভাবে কাজ করাই আমাদের লক্ষ্য।\n\nSKO একটি কেন্দ্রীয় ছাতাসংগঠন, যার অধীনে বিভিন্ন ধরনের সহযোগী শিক্ষক সংগঠনসমূহ একযোগে কাজ করে থাকে। আমরা শিক্ষা, গবেষণা, প্রশিক্ষণ, কল্যাণ এবং নীতিগত প্রচারণার মাধ্যমে একটি সমৃদ্ধ ও মানসম্মত শিক্ষা ব্যবস্থা গড়ে তুলতে প্রতিশ্রুতিবদ্ধ।",
            "body_en": "SKO is a national platform uniting teachers, head teachers, assistant teachers and educational employees across Bangladesh. We work together to improve education, uphold professional dignity, protect rights and support educational institutions.\n\nAs a central umbrella organization, SKO coordinates teacher organizations through education, research, training, welfare and policy advocacy."
        },
        "sort_order": 2,
        "is_active": true,
        "image_path": "assets/frontend/sko/assets/images/campaign-video.jpg"
    },
    {
        "type": "about",
        "title_bn": "আমাদের লক্ষ্য",
        "title_en": "Our goal",
        "settings": {
            "group": "goal",
            "body_bn": "শিক্ষক-কর্মচারীদের ন্যায্য অধিকার, পেশাগত মর্যাদা ও কল্যাণ নিশ্চিত করে একটি শক্তিশালী, সমন্বিত ও টেকসই শিক্ষা ব্যবস্থা গড়ে তোলা।",
            "body_en": "Build a strong, coordinated and sustainable education system that protects the rights, professional dignity and welfare of teachers and educational employees."
        },
        "sort_order": 3,
        "is_active": true,
        "icon": "fa-bullseye"
    },
    {
        "type": "about",
        "title_bn": "আমাদের উদ্দেশ্য",
        "title_en": "Our purpose",
        "settings": {
            "group": "purpose",
            "body_bn": "শিক্ষার মান উন্নয়ন, শিক্ষক ও সংশ্লিষ্ট কর্মচারীদের চাকরির নিরাপত্তা, পেশাগত উন্নয়ন ও সামাজিক মর্যাদা প্রতিষ্ঠা এবং শিক্ষা খাতে সার্বিক উন্নয়নে ভূমিকা রাখা।",
            "body_en": "Improve education quality, job security, professional development and social dignity for teachers and educational employees."
        },
        "sort_order": 4,
        "is_active": true,
        "icon": "fa-eye"
    },
    {
        "type": "about",
        "title_bn": "আমাদের দৃষ্টিভঙ্গি",
        "title_en": "Our vision",
        "settings": {
            "group": "vision",
            "body_bn": "একটি মর্যাদাপূর্ণ, নিরাপদ ও মানসম্মত শিক্ষা ব্যবস্থার মাধ্যমে জ্ঞানভিত্তিক ও মানবিক বাংলাদেশ গঠন।",
            "body_en": "Build a knowledgeable and humane Bangladesh through a dignified, secure and quality education system."
        },
        "sort_order": 5,
        "is_active": true,
        "icon": "fa-binoculars"
    },
    {
        "type": "about",
        "title_bn": "আমাদের মিশন",
        "title_en": "Our mission",
        "settings": {
            "group": "mission",
            "body_bn": "শিক্ষক ও শিক্ষা কর্মচারীদের ঐক্যবদ্ধ করে অধিকার, কল্যাণ ও পেশাগত উন্নয়নে দীর্ঘমেয়াদি ও কার্যকরী উদ্যোগ বাস্তবায়ন।",
            "body_en": "Unite teachers and educational employees to deliver effective long term initiatives for rights, welfare and professional development."
        },
        "sort_order": 6,
        "is_active": true,
        "icon": "fa-rocket"
    },
    {
        "type": "about",
        "title_bn": "বেসরকারি শিক্ষক-কর্মচারীদের চাকরি জাতীয়করণের দাবি ও প্রচেষ্টা",
        "title_en": "Advocate for nationalization of non-government teaching and educational employee jobs",
        "settings": {
            "group": "objective"
        },
        "sort_order": 7,
        "is_active": true,
        "icon": "fa-circle-check"
    },
    {
        "type": "about",
        "title_bn": "শিক্ষকদের পেশাগত দক্ষতা উন্নয়নে প্রশিক্ষণ ও সক্ষমতা বৃদ্ধি",
        "title_en": "Strengthen teacher skills through training and capacity development",
        "settings": {
            "group": "objective"
        },
        "sort_order": 8,
        "is_active": true,
        "icon": "fa-circle-check"
    },
    {
        "type": "about",
        "title_bn": "শিক্ষার মানোন্নয়ন ও আধুনিক শিক্ষা ব্যবস্থার প্রসার",
        "title_en": "Promote education quality and modern teaching systems",
        "settings": {
            "group": "objective"
        },
        "sort_order": 9,
        "is_active": true,
        "icon": "fa-circle-check"
    },
    {
        "type": "about",
        "title_bn": "সদস্যদের কল্যাণ ও সহায়তা কর্মসূচি বাস্তবায়ন",
        "title_en": "Implement welfare and assistance programmes for members",
        "settings": {
            "group": "objective"
        },
        "sort_order": 10,
        "is_active": true,
        "icon": "fa-circle-check"
    },
    {
        "type": "about",
        "title_bn": "শিক্ষা-নীতি সম্পর্কিত গবেষণা, প্রস্তাব ও নীতিনির্ধারণে অংশগ্রহণ",
        "title_en": "Participate in education policy research and proposals",
        "settings": {
            "group": "objective"
        },
        "sort_order": 11,
        "is_active": true,
        "icon": "fa-circle-check"
    },
    {
        "type": "about",
        "title_bn": "শিক্ষা সংশ্লিষ্ট বিভিন্ন সমস্যার সমাধানে সম্মিলিত উদ্যোগ গ্রহণ",
        "title_en": "Take collective action to address challenges in education",
        "settings": {
            "group": "objective"
        },
        "sort_order": 12,
        "is_active": true,
        "icon": "fa-circle-check"
    },
    {
        "type": "about",
        "title_bn": "শিক্ষক, প্রধান শিক্ষক, কর্মচারী এবং সংশ্লিষ্ট সকলের ঐক্য ও সহযোগিতা জোরদার করা",
        "title_en": "Strengthen unity among teachers, head teachers and educational employees",
        "settings": {
            "group": "objective"
        },
        "sort_order": 13,
        "is_active": true,
        "icon": "fa-circle-check"
    },
    {
        "type": "about",
        "title_bn": "SKO পরিচিতি",
        "title_en": "About SKO",
        "settings": {
            "group": "sidebar"
        },
        "sort_order": 14,
        "is_active": true,
        "link": "/about",
        "icon": "fa-book-open"
    },
    {
        "type": "about",
        "title_bn": "সাংগঠনিক কাঠামো",
        "title_en": "Organizational structure",
        "settings": {
            "group": "sidebar"
        },
        "sort_order": 15,
        "is_active": true,
        "link": "/leadership",
        "icon": "fa-sitemap"
    },
    {
        "type": "about",
        "title_bn": "সহযোগী সংগঠনসমূহ",
        "title_en": "Associate organizations",
        "settings": {
            "group": "sidebar"
        },
        "sort_order": 16,
        "is_active": true,
        "link": "/associate-orgs",
        "icon": "fa-layer-group"
    },
    {
        "type": "about",
        "title_bn": "ইতিহাস ও অর্জন",
        "title_en": "History and achievements",
        "settings": {
            "group": "sidebar"
        },
        "sort_order": 17,
        "is_active": true,
        "link": "/about#journey",
        "icon": "fa-trophy"
    },
    {
        "type": "about",
        "title_bn": "বার্ষিক প্রতিবেদন",
        "title_en": "Annual reports",
        "settings": {
            "group": "sidebar"
        },
        "sort_order": 18,
        "is_active": true,
        "link": "/publications",
        "icon": "fa-chart-line"
    },
    {
        "type": "about",
        "title_bn": "SKO গঠনতন্ত্র",
        "title_en": "SKO constitution",
        "settings": {
            "group": "document"
        },
        "sort_order": 19,
        "is_active": true,
        "link": "/assets/frontend/sko/assets/pdf/sko-constitution.pdf",
        "icon": "fa-file-pdf"
    },
    {
        "type": "about",
        "title_bn": "সদস্য নিবন্ধন নির্দেশিকা",
        "title_en": "Member registration guide",
        "settings": {
            "group": "document"
        },
        "sort_order": 20,
        "is_active": true,
        "link": "/assets/frontend/sko/assets/pdf/member-registration-guide.pdf",
        "icon": "fa-file-pdf"
    },
    {
        "type": "about",
        "title_bn": "কেন্দ্রীয় সাধারণ সভা",
        "title_en": "Central general meeting",
        "settings": {
            "group": "photo"
        },
        "sort_order": 21,
        "is_active": true,
        "image_path": "assets/frontend/sko/assets/images/meeting.jpg"
    },
    {
        "type": "about",
        "title_bn": "প্রতিষ্ঠা",
        "title_en": "Foundation",
        "settings": {
            "group": "milestone"
        },
        "sort_order": 22,
        "is_active": true,
        "subtitle_bn": "২০১৪",
        "subtitle_en": "2014",
        "icon": "fa-flag"
    },
    {
        "type": "about",
        "title_bn": "সংগঠন বিস্তার",
        "title_en": "Organizational development",
        "settings": {
            "group": "milestone"
        },
        "sort_order": 23,
        "is_active": true,
        "subtitle_bn": "২০১৫ - ২০১৭",
        "subtitle_en": "2015 - 2017",
        "icon": "fa-people-group"
    },
    {
        "type": "about",
        "title_bn": "দেশব্যাপী সম্প্রসারণ",
        "title_en": "Nationwide expansion",
        "settings": {
            "group": "milestone"
        },
        "sort_order": 24,
        "is_active": true,
        "subtitle_bn": "২০১৮ - ২০২০",
        "subtitle_en": "2018 - 2020",
        "icon": "fa-chart-column"
    },
    {
        "type": "about",
        "title_bn": "সেবার পরিসর বৃদ্ধি",
        "title_en": "Expanding services",
        "settings": {
            "group": "milestone"
        },
        "sort_order": 25,
        "is_active": true,
        "subtitle_bn": "২০২১ - ২০২৩",
        "subtitle_en": "2021 - 2023",
        "icon": "fa-layer-group"
    },
    {
        "type": "about",
        "title_bn": "ডিজিটাল রূপান্তর",
        "title_en": "Digital transformation",
        "settings": {
            "group": "milestone"
        },
        "sort_order": 26,
        "is_active": true,
        "subtitle_bn": "২০২৪ - ২০২৫",
        "subtitle_en": "2024 - 2025",
        "icon": "fa-display"
    },
    {
        "type": "about",
        "title_bn": "ভবিষ্যৎ লক্ষ্য",
        "title_en": "Future goals",
        "settings": {
            "group": "milestone"
        },
        "sort_order": 27,
        "is_active": true,
        "subtitle_bn": "২০২৬ ও পরবর্তী",
        "subtitle_en": "2026 and beyond",
        "icon": "fa-flag-checkered"
    }
]
JSON, true, 512, JSON_THROW_ON_ERROR);
        foreach ($items as $item) {
            WebsiteItem::create($item);
        }
    }
}
