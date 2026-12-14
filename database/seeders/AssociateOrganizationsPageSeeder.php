<?php

namespace Database\Seeders;

use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;

class AssociateOrganizationsPageSeeder extends Seeder
{
    public function run(): void
    {
        if (WebsiteItem::where('type', 'associate-orgs')->exists()) {
            return;
        }

        $items = json_decode(<<<'JSON'
[
    {
        "type": "associate-orgs",
        "title_bn": "সহযোগী সংগঠনসমূহ",
        "title_en": "Associate Organizations",
        "subtitle_bn": "SKO-এর আওতাভুক্ত বিভিন্ন পেশাভিত্তিক শিক্ষক ও কর্মচারীদের সহযোগী সংগঠনসমূহের তালিকা ও বিস্তারিত তথ্য।",
        "subtitle_en": "Directory and details of professional teacher and employee associate organizations under SKO.",
        "image_path": "assets/frontend/sko/assets/images/hero-banner.jpg",
        "settings": {
            "group": "hero"
        },
        "sort_order": 1,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "নতুন সহযোগী সংগঠন অন্তর্ভুক্তির আবেদন",
        "title_en": "Apply to join as an associate organization",
        "subtitle_bn": "SKO-এর আওতায় নতুন শিক্ষক ও কর্মচারী সংগঠনকে সহযোগী সংগঠন হিসেবে অন্তর্ভুক্ত করতে আবেদন করুন।",
        "subtitle_en": "Apply to affiliate your teacher or educational employee organization with SKO.",
        "link": "/contact",
        "icon": "fa-plus",
        "settings": {
            "group": "join",
            "button_bn": "আবেদন করুন",
            "button_en": "Apply now",
            "icon_style": "solid"
        },
        "sort_order": 2,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "SKO পরিবারে যুক্ত হোন",
        "title_en": "Join the SKO family",
        "subtitle_bn": "আপনার শিক্ষক বা কর্মচারী সংগঠনকে SKO-এর সহযোগী সংগঠন হিসেবে অন্তর্ভুক্ত করুন এবং বৃহত্তর ঐক্য, অধিকার ও কল্যাণের আন্দোলনে অংশ নিন।",
        "subtitle_en": "Affiliate your teacher or employee organization with SKO and join the collective movement for unity, rights and welfare.",
        "link": "/guidelines",
        "icon": "fa-handshake-angle",
        "settings": {
            "group": "cta",
            "button_bn": "সহযোগী সংগঠন অন্তর্ভুক্তির নিয়মাবলী",
            "button_en": "Affiliation guidelines",
            "icon_style": "solid"
        },
        "sort_order": 3,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "সংগঠনের বিস্তারিত",
        "title_en": "Organization Details",
        "subtitle_bn": "SKO-এর আওতাভুক্ত সহযোগী সংগঠনের পূর্ণাঙ্গ তথ্য, কাঠামো, কমিটি ও কার্যক্রম।",
        "subtitle_en": "Comprehensive information, organizational structure, committees and activities of the SKO associate organization.",
        "image_path": "assets/frontend/sko/assets/images/hero-banner.jpg",
        "settings": {
            "group": "details-hero"
        },
        "sort_order": 4,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "শিক্ষক ও কর্মচারীদের ন্যায্য অধিকার ও পেশাগত মর্যাদা রক্ষা ও উন্নয়ন।",
        "title_en": "Protect and advance the legitimate rights and professional dignity of teachers and employees.",
        "icon": "fa-circle-check",
        "settings": {
            "group": "objective",
            "icon_style": "solid"
        },
        "sort_order": 5,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "শিক্ষার মানোন্নয়ন ও মানসম্মত শিক্ষা ব্যবস্থা গঠনে সমন্বিত ভূমিকা রাখা।",
        "title_en": "Play a coordinated role in improving education quality and building an inclusive education system.",
        "icon": "fa-circle-check",
        "settings": {
            "group": "objective",
            "icon_style": "solid"
        },
        "sort_order": 6,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "শিক্ষক-কর্মচারীদের পেশাগত দক্ষতা বৃদ্ধি ও প্রশিক্ষণ কর্মসূচি আয়োজন।",
        "title_en": "Organize training programs to enhance professional skills of teachers and educational staff.",
        "icon": "fa-circle-check",
        "settings": {
            "group": "objective",
            "icon_style": "solid"
        },
        "sort_order": 7,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "শিক্ষানীতি বিষয়ে গবেষণা, মতামত ও গঠনমূলক সুপারিশ প্রদান।",
        "title_en": "Conduct research and provide constructive recommendations on national education policies.",
        "icon": "fa-circle-check",
        "settings": {
            "group": "objective",
            "icon_style": "solid"
        },
        "sort_order": 8,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "সদস্যদের কল্যাণ, পারস্পরিক সহযোগিতা ও সাংগঠনিক ঐক্য সুদৃঢ় করা।",
        "title_en": "Strengthen member welfare, mutual cooperation and organizational unity.",
        "icon": "fa-circle-check",
        "settings": {
            "group": "objective",
            "icon_style": "solid"
        },
        "sort_order": 9,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "সংগঠনের গঠনতন্ত্র",
        "title_en": "Organization constitution",
        "link": "/constitution",
        "icon": "fa-file-pdf",
        "settings": {
            "group": "document",
            "icon_style": "regular"
        },
        "sort_order": 10,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "অনুমোদিত কমিটির তালিকা",
        "title_en": "Approved committee directory",
        "link": "/committee-directory",
        "icon": "fa-users-rectangle",
        "settings": {
            "group": "document",
            "icon_style": "solid"
        },
        "sort_order": 11,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "সদস্যপদ নীতিমালা (PDF)",
        "title_en": "Membership guidelines (PDF)",
        "link": "/assets/frontend/sko/assets/pdf/member-registration-guide.pdf",
        "icon": "fa-file-pdf",
        "settings": {
            "group": "document",
            "icon_style": "regular"
        },
        "sort_order": 12,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "বার্ষিক প্রতিবেদন (PDF)",
        "title_en": "Annual activity report (PDF)",
        "link": "/assets/frontend/sko/assets/pdf/annual-activity-report.pdf",
        "icon": "fa-file-pdf",
        "settings": {
            "group": "document",
            "icon_style": "regular"
        },
        "sort_order": 13,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "সদস্য নিবন্ধন",
        "title_en": "Member registration",
        "link": "/registration",
        "icon": "fa-user-plus",
        "settings": {
            "group": "quick-link",
            "icon_style": "solid"
        },
        "sort_order": 14,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "সদস্য যাচাই",
        "title_en": "Member verification",
        "link": "/verify-member",
        "icon": "fa-user-check",
        "settings": {
            "group": "quick-link",
            "icon_style": "solid"
        },
        "sort_order": 15,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "সহযোগী সংগঠনসমূহ",
        "title_en": "Associate organizations",
        "link": "/associate-orgs",
        "icon": "fa-users",
        "settings": {
            "group": "quick-link",
            "icon_style": "solid"
        },
        "sort_order": 16,
        "is_active": true
    },
    {
        "type": "associate-orgs",
        "title_bn": "সংগঠনের গঠনতন্ত্র",
        "title_en": "Organization constitution",
        "link": "/constitution",
        "icon": "fa-file-pdf",
        "settings": {
            "group": "quick-link",
            "icon_style": "regular"
        },
        "sort_order": 17,
        "is_active": true
    }
]
JSON, true, 512, JSON_THROW_ON_ERROR);

        foreach ($items as $item) {
            WebsiteItem::create($item);
        }
    }
}
