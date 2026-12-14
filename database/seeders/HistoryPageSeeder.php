<?php

namespace Database\Seeders;

use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;

class HistoryPageSeeder extends Seeder
{
    public function run(): void
    {
        if (WebsiteItem::where('type', 'history')->exists()) {
            return;
        }
        $items = json_decode(<<<'JSON'
[
    {
        "type": "history",
        "title_bn": "ইতিহাস ও অর্জন",
        "title_en": "History and achievements",
        "settings": {
            "group": "hero"
        },
        "sort_order": 1,
        "is_active": true,
        "subtitle_bn": "SKO-এর গৌরবময় পথচলা, গুরুত্বপূর্ণ মাইলফলক ও উল্লেখযোগ্য অর্জন",
        "subtitle_en": "Our journey, important milestones and achievements in teacher employee unity and welfare.",
        "image_path": "assets/frontend/sko/assets/images/hero-banner.jpg"
    },
    {
        "type": "history",
        "title_bn": "প্রতিষ্ঠা",
        "title_en": "Foundation",
        "settings": {
            "group": "timeline",
            "body_bn": "শিক্ষক, কর্মচারী ও শিক্ষা প্রতিষ্ঠানের স্বার্থরক্ষায় ঐক্যবদ্ধ প্রাথমিক উদ্যোগ হিসেবে SKO-এর যাত্রা শুরু।",
            "body_en": "SKO began as a collective initiative to protect the interests of teachers, educational employees and institutions.",
            "icon_style": "solid"
        },
        "sort_order": 2,
        "is_active": true,
        "subtitle_bn": "২০১৮",
        "subtitle_en": "2018",
        "icon": "fa-users"
    },
    {
        "type": "history",
        "title_bn": "সংগঠন বিস্তার",
        "title_en": "Organizational development",
        "settings": {
            "group": "timeline",
            "body_bn": "বিভাগ, জেলা ও উপজেলা পর্যায়ে সংগঠনের কাঠামো গঠনের প্রক্রিয়া শুরু হয়।",
            "body_en": "Work began to establish divisional, district and upazila organizational structures.",
            "icon_style": "solid"
        },
        "sort_order": 3,
        "is_active": true,
        "subtitle_bn": "২০১৯",
        "subtitle_en": "2019",
        "icon": "fa-sitemap"
    },
    {
        "type": "history",
        "title_bn": "নীতিমালা প্রণয়ন",
        "title_en": "Policy development",
        "settings": {
            "group": "timeline",
            "body_bn": "সদস্যপদ, সংগঠন পরিচালনা ও কার্যক্রমের জন্য গঠনতন্ত্র অনুমোদন ও কার্যকর।",
            "body_en": "The constitution and guidelines for membership, organizational management and activities were approved.",
            "icon_style": "regular"
        },
        "sort_order": 4,
        "is_active": true,
        "subtitle_bn": "২০২০",
        "subtitle_en": "2020",
        "icon": "fa-file-lines"
    },
    {
        "type": "history",
        "title_bn": "সাংগঠনিক শক্তি বৃদ্ধি",
        "title_en": "Strengthening the organization",
        "settings": {
            "group": "timeline",
            "body_bn": "দেশব্যাপী সহযোগী সংগঠনসমূহকে সমন্বিত করে কেন্দ্রীয় কাঠামো আরও শক্তিশালী করা হয়।",
            "body_en": "The central structure was strengthened through coordination with teacher employee organizations nationwide.",
            "icon_style": "solid"
        },
        "sort_order": 5,
        "is_active": true,
        "subtitle_bn": "২০২১",
        "subtitle_en": "2021",
        "icon": "fa-users-gear"
    },
    {
        "type": "history",
        "title_bn": "ডিজিটাল রূপান্তর",
        "title_en": "Digital transformation",
        "settings": {
            "group": "timeline",
            "body_bn": "সদস্য ব্যবস্থাপনা ও সংগঠনের কার্যক্রম ডিজিটাল প্ল্যাটফর্মে স্থানান্তরের উদ্যোগ গ্রহণ।",
            "body_en": "Work began to move member management and organizational activities onto a digital platform.",
            "icon_style": "solid"
        },
        "sort_order": 6,
        "is_active": true,
        "subtitle_bn": "২০২৩",
        "subtitle_en": "2023",
        "icon": "fa-laptop-code"
    },
    {
        "type": "history",
        "title_bn": "নতুন দিগন্ত",
        "title_en": "New horizons",
        "settings": {
            "group": "timeline",
            "body_bn": "বহুমাত্রিক সেবা, প্রশিক্ষণ, গবেষণা ও কল্যাণমূলক কার্যক্রমে উল্লেখযোগ্য অগ্রগতি ও সম্প্রসারণ।",
            "body_en": "Services, training, research and welfare activities continued to expand.",
            "icon_style": "solid"
        },
        "sort_order": 7,
        "is_active": true,
        "subtitle_bn": "২০২৬",
        "subtitle_en": "2026",
        "icon": "fa-chart-line"
    },
    {
        "type": "history",
        "title_bn": "দেশব্যাপী শক্তিশালী সংগঠন কাঠামো",
        "title_en": "A strong nationwide organizational structure",
        "settings": {
            "group": "achievement"
        },
        "sort_order": 8,
        "is_active": true,
        "icon": "fa-trophy"
    },
    {
        "type": "history",
        "title_bn": "শিক্ষক কর্মচারীদের ঐক্য",
        "title_en": "Unity among teachers and educational employees",
        "settings": {
            "group": "achievement"
        },
        "sort_order": 9,
        "is_active": true,
        "icon": "fa-users"
    },
    {
        "type": "history",
        "title_bn": "শিক্ষক-কর্মচারীদের অধিকার সংরক্ষণে ভূমিকা",
        "title_en": "Protecting the rights of teachers and employees",
        "settings": {
            "group": "achievement"
        },
        "sort_order": 10,
        "is_active": true,
        "icon": "fa-graduation-cap"
    },
    {
        "type": "history",
        "title_bn": "নীতিমালা, গবেষণা ও প্রস্তাবনা প্রণয়ন",
        "title_en": "Policy research and proposals",
        "settings": {
            "group": "achievement"
        },
        "sort_order": 11,
        "is_active": true,
        "icon": "fa-handshake"
    },
    {
        "type": "history",
        "title_bn": "শিক্ষা খাতের গুরুত্বপূর্ণ ইস্যুতে নীতিগত সুপারিশ প্রদান",
        "title_en": "Policy recommendations on important education issues",
        "settings": {
            "group": "special"
        },
        "sort_order": 12,
        "is_active": true,
        "icon": "fa-circle-check"
    },
    {
        "type": "history",
        "title_bn": "সদস্যদের কল্যাণে বিভিন্ন সহায়তা ও সেবা কর্মসূচি বাস্তবায়ন",
        "title_en": "Welfare support and services for members",
        "settings": {
            "group": "special"
        },
        "sort_order": 13,
        "is_active": true,
        "icon": "fa-circle-check"
    },
    {
        "type": "history",
        "title_bn": "শিক্ষা প্রতিষ্ঠান, শিক্ষক ও কর্মচারীদের স্বার্থে নীতি-সংলাপ ও অ্যাডভোকেসি",
        "title_en": "Dialogue and advocacy for institutions, teachers and employees",
        "settings": {
            "group": "special"
        },
        "sort_order": 14,
        "is_active": true,
        "icon": "fa-circle-check"
    },
    {
        "type": "history",
        "title_bn": "শিক্ষক কর্মচারীদের সমাবেশ",
        "title_en": "Teacher employee assembly",
        "settings": {
            "group": "photo"
        },
        "sort_order": 15,
        "is_active": true,
        "image_path": "assets/frontend/sko/assets/images/meeting.jpg"
    },
    {
        "type": "history",
        "title_bn": "ঐক্য ও অধিকার কর্মসূচি",
        "title_en": "Unity and rights programme",
        "settings": {
            "group": "photo"
        },
        "sort_order": 16,
        "is_active": true,
        "image_path": "assets/frontend/sko/assets/images/campaign-video.jpg"
    },
    {
        "type": "history",
        "title_bn": "কেন্দ্রীয় সাধারণ সভা",
        "title_en": "Central general meeting",
        "settings": {
            "group": "photo"
        },
        "sort_order": 17,
        "is_active": true,
        "image_path": "assets/frontend/sko/assets/images/hero-01.png"
    }
]
JSON, true, 512, JSON_THROW_ON_ERROR);
        foreach ($items as $item) {
            WebsiteItem::create($item);
        }
    }
}
