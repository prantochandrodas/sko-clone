<?php

namespace Database\Seeders;

use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;

class WebsiteItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = json_decode(<<<'JSON'
[
    {
        "type": "banner",
        "title_bn": "শিক্ষক কর্মচারী ঐক্য জোট (SKO)",
        "title_en": "Teacher Employee Unity Alliance (SKO)",
        "subtitle_bn": "শিক্ষক, কর্মচারী ও শিক্ষা প্রতিষ্ঠানসমূহের অধিকার, মর্যাদা ও কল্যাণে ঐক্যবদ্ধ প্ল্যাটফর্ম",
        "subtitle_en": "A united platform for the rights, dignity and welfare of teachers, employees and educational institutions",
        "image_path": "assets/frontend/sko/assets/images/hero-01.png",
        "link": "/registration",
        "settings": {
            "button_bn": "সদস্য নিবন্ধন করুন",
            "button_en": "Register as a member",
            "secondary_bn": "সদস্য যাচাই",
            "secondary_en": "Verify membership",
            "secondary_link": "/verify-member",
            "benefit_1_bn": "অধিকার রক্ষা",
            "benefit_1_en": "Protecting rights",
            "benefit_2_bn": "পেশাগত উন্নয়ন",
            "benefit_2_en": "Professional development",
            "benefit_3_bn": "কল্যাণ ও সহায়তা",
            "benefit_3_en": "Welfare and support"
        },
        "sort_order": 1,
        "is_active": true
    },
    {
        "type": "banner",
        "title_bn": "শিক্ষক কর্মচারী ঐক্য জোট (SKO)",
        "title_en": "Teacher Employee Unity Alliance (SKO)",
        "subtitle_bn": "শিক্ষক, কর্মচারী ও শিক্ষা প্রতিষ্ঠানসমূহের অধিকার, মর্যাদা ও কল্যাণে ঐক্যবদ্ধ প্ল্যাটফর্ম",
        "subtitle_en": "A united platform for the rights, dignity and welfare of teachers, employees and educational institutions",
        "image_path": "assets/frontend/sko/assets/images/hero-02.png",
        "link": "/registration",
        "settings": {
            "button_bn": "সদস্য নিবন্ধন করুন",
            "button_en": "Register as a member",
            "secondary_bn": "সদস্য যাচাই",
            "secondary_en": "Verify membership",
            "secondary_link": "/verify-member",
            "benefit_1_bn": "অধিকার রক্ষা",
            "benefit_1_en": "Protecting rights",
            "benefit_2_bn": "পেশাগত উন্নয়ন",
            "benefit_2_en": "Professional development",
            "benefit_3_bn": "কল্যাণ ও সহায়তা",
            "benefit_3_en": "Welfare and support"
        },
        "sort_order": 2,
        "is_active": true
    },
    {
        "type": "shortcut",
        "title_bn": "সদস্য নিবন্ধন",
        "title_en": "Member registration",
        "subtitle_bn": "অনলাইনে আবেদন",
        "subtitle_en": "Apply online",
        "icon": "fa-users",
        "link": "/registration",
        "sort_order": 1,
        "is_active": true
    },
    {
        "type": "shortcut",
        "title_bn": "সদস্য যাচাই",
        "title_en": "Member verification",
        "subtitle_bn": "সদস্য নম্বর দিয়ে",
        "subtitle_en": "Using member number",
        "icon": "fa-address-card",
        "link": "/verify-member",
        "sort_order": 2,
        "is_active": true
    },
    {
        "type": "shortcut",
        "title_bn": "QR যাচাই",
        "title_en": "QR verification",
        "subtitle_bn": "পরিচয়পত্র যাচাই",
        "subtitle_en": "Verify identity card",
        "icon": "fa-qrcode",
        "link": "/verify-qr",
        "sort_order": 3,
        "is_active": true
    },
    {
        "type": "shortcut",
        "title_bn": "নবায়ন",
        "title_en": "Renewal",
        "subtitle_bn": "সদস্যপদ নবায়ন",
        "subtitle_en": "Renew membership",
        "icon": "fa-rotate",
        "link": "/membership-renewal-service-details",
        "sort_order": 4,
        "is_active": true
    },
    {
        "type": "shortcut",
        "title_bn": "সনদ ও প্রত্যয়ন",
        "title_en": "Certificates",
        "subtitle_bn": "অনলাইনে আবেদন",
        "subtitle_en": "Apply online",
        "icon": "fa-file-circle-check",
        "link": "/verify-cert",
        "sort_order": 5,
        "is_active": true
    },
    {
        "type": "shortcut",
        "title_bn": "সদস্য সহায়তা",
        "title_en": "Member support",
        "subtitle_bn": "জিজ্ঞাসা ও অভিযোগ",
        "subtitle_en": "Questions and complaints",
        "icon": "fa-headset",
        "link": "/contact",
        "sort_order": 6,
        "is_active": true
    }
]
JSON, true, 512, JSON_THROW_ON_ERROR);
        foreach (collect($items)->groupBy('type') as $type => $group) {
            if (WebsiteItem::where('type', $type)->exists()) {
                continue;
            }
            foreach ($group as $item) {
                WebsiteItem::create($item);
            }
        }
    }
}
