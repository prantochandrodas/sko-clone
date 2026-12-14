<?php

namespace Database\Seeders;

use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;

class ConstitutionPageSeeder extends Seeder
{
    public function run(): void
    {
        if (WebsiteItem::where('type', 'constitution')->exists()) {
            return;
        }
        $items = json_decode(<<<'JSON'
[
    {
        "type": "constitution",
        "title_bn": "সংগঠনের গঠনতন্ত্র",
        "title_en": "Organization constitution",
        "settings": {
            "group": "hero"
        },
        "sort_order": 1,
        "is_active": true,
        "subtitle_bn": "শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর উদ্দেশ্য, কাঠামো, সদস্যপদ, পরিচালনা ও কার্যপদ্ধতির মূল নীতিমালা",
        "subtitle_en": "Principles governing the purpose, structure, membership and administration of SKO.",
        "image_path": "assets/frontend/sko/assets/images/hero-banner.jpg"
    },
    {
        "type": "constitution",
        "title_bn": "প্রারম্ভিক অংশ",
        "title_en": "Preface",
        "settings": {
            "group": "chapter",
            "kind": "preface",
            "page_start": 2,
            "page_end": 3
        },
        "sort_order": 2,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "প্রথম অধ্যায়: নাম ও পরিচিতি",
        "title_en": "Name and identity",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 4,
            "page_end": 4
        },
        "sort_order": 3,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "দ্বিতীয় অধ্যায়: লক্ষ্য ও উদ্দেশ্য",
        "title_en": "Goals and objectives",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 5,
            "page_end": 5
        },
        "sort_order": 4,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "তৃতীয় অধ্যায়: সদস্যপদ",
        "title_en": "Membership",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 6,
            "page_end": 6
        },
        "sort_order": 5,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "চতুর্থ অধ্যায়: সাংগঠনিক কাঠামো",
        "title_en": "Organizational structure",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 7,
            "page_end": 7
        },
        "sort_order": 6,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "পঞ্চম অধ্যায়: দায়িত্ব ও ক্ষমতা",
        "title_en": "Responsibilities and powers",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 8,
            "page_end": 8
        },
        "sort_order": 7,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "ষষ্ঠ অধ্যায়: মেয়াদ, নির্বাচন ও শূন্যপদ",
        "title_en": "Terms, elections and vacancies",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 9,
            "page_end": 9
        },
        "sort_order": 8,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "সপ্তম অধ্যায়: সভা ও সিদ্ধান্ত",
        "title_en": "Meetings and decisions",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 10,
            "page_end": 10
        },
        "sort_order": 9,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "অষ্টম অধ্যায়: অর্থ, তহবিল ও নিরীক্ষা",
        "title_en": "Finance, funds and audit",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 11,
            "page_end": 11
        },
        "sort_order": 10,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "নবম অধ্যায়: শৃঙ্খলা, অভিযোগ ও বিরোধ নিষ্পত্তি",
        "title_en": "Discipline, complaints and dispute resolution",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 12,
            "page_end": 12
        },
        "sort_order": 11,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "দশম অধ্যায়: উপকমিটি, প্রকাশনা ও সম্পদ",
        "title_en": "Subcommittees, publications and assets",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 13,
            "page_end": 13
        },
        "sort_order": 12,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "একাদশ অধ্যায়: গঠনতন্ত্র সংশোধন",
        "title_en": "Constitutional amendments",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 14,
            "page_end": 14
        },
        "sort_order": 13,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "দ্বাদশ অধ্যায়: বিলুপ্তি",
        "title_en": "Dissolution",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 15,
            "page_end": 15
        },
        "sort_order": 14,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "ত্রয়োদশ অধ্যায়: বিবিধ ও অন্তর্বর্তী বিধান",
        "title_en": "Miscellaneous and transitional provisions",
        "settings": {
            "group": "chapter",
            "kind": "chapter",
            "page_start": 16,
            "page_end": 16
        },
        "sort_order": 15,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "অনুমোদন ও সংযোজনী",
        "title_en": "Approval and appendices",
        "settings": {
            "group": "chapter",
            "kind": "appendix",
            "page_start": 17,
            "page_end": 18
        },
        "sort_order": 16,
        "is_active": true
    },
    {
        "type": "constitution",
        "title_bn": "পূর্ণাঙ্গ গঠনতন্ত্র",
        "title_en": "Full constitution",
        "settings": {
            "group": "document"
        },
        "sort_order": 17,
        "is_active": true,
        "link": "/assets/frontend/sko/assets/pdf/sko-constitution.pdf"
    },
    {
        "type": "constitution",
        "title_bn": "গঠনতন্ত্রের সংস্করণ",
        "title_en": "Constitution version",
        "settings": {
            "group": "info"
        },
        "sort_order": 18,
        "is_active": true,
        "subtitle_bn": "১ম (সংশোধিত)",
        "subtitle_en": "First revised edition",
        "icon": "fa-file-lines"
    },
    {
        "type": "constitution",
        "title_bn": "অনুমোদনের তারিখ",
        "title_en": "Approval date",
        "settings": {
            "group": "info"
        },
        "sort_order": 19,
        "is_active": true,
        "subtitle_bn": "১৫ জানুয়ারি, ২০২৬",
        "subtitle_en": "15 January 2026",
        "icon": "fa-file-lines"
    },
    {
        "type": "constitution",
        "title_bn": "অনুমোদনকারী কর্তৃপক্ষ",
        "title_en": "Approving authority",
        "settings": {
            "group": "info"
        },
        "sort_order": 20,
        "is_active": true,
        "subtitle_bn": "কেন্দ্রীয় কার্যনির্বাহী কমিটি",
        "subtitle_en": "Central executive committee",
        "icon": "fa-file-lines"
    },
    {
        "type": "constitution",
        "title_bn": "মোট ধারা/উপধারা",
        "title_en": "Clauses and subclauses",
        "settings": {
            "group": "info"
        },
        "sort_order": 21,
        "is_active": true,
        "subtitle_bn": "৭৮টি",
        "subtitle_en": "78",
        "icon": "fa-file-lines"
    },
    {
        "type": "constitution",
        "title_bn": "বর্তমান অবস্থা",
        "title_en": "Current status",
        "settings": {
            "group": "info"
        },
        "sort_order": 22,
        "is_active": true,
        "subtitle_bn": "কার্যকর",
        "subtitle_en": "Effective",
        "icon": "fa-file-lines"
    },
    {
        "type": "constitution",
        "title_bn": "গঠনতন্ত্রের গুরুত্ব",
        "title_en": "Why the constitution matters",
        "settings": {
            "group": "highlight",
            "body_bn": "সংগঠনের উদ্দেশ্য ও লক্ষ্য নির্ধারণ করে",
            "body_en": "Defines the organization’s purpose and goals"
        },
        "sort_order": 23,
        "is_active": true,
        "icon": "fa-scale-balanced"
    },
    {
        "type": "constitution",
        "title_bn": "সদস্যপদ, অধিকার ও দায়িত্ব",
        "title_en": "Membership, rights and responsibilities",
        "settings": {
            "group": "highlight",
            "body_bn": "সদস্যদের অধিকার ও দায়িত্ব নির্ধারণ করে",
            "body_en": "Sets out members’ rights and responsibilities"
        },
        "sort_order": 24,
        "is_active": true,
        "icon": "fa-users"
    },
    {
        "type": "constitution",
        "title_bn": "কাঠামো ও কার্যপদ্ধতি",
        "title_en": "Structure and procedures",
        "settings": {
            "group": "highlight",
            "body_bn": "সাংগঠনিক কাঠামো ও কার্যপদ্ধতি নির্ধারণ করে",
            "body_en": "Defines organizational structure and procedures"
        },
        "sort_order": 25,
        "is_active": true,
        "icon": "fa-gear"
    },
    {
        "type": "constitution",
        "title_bn": "শৃঙ্খলা ও স্থায়িত্ব",
        "title_en": "Discipline and stability",
        "settings": {
            "group": "highlight",
            "body_bn": "সংগঠনের শৃঙ্খলা, স্বচ্ছতা ও স্থায়িত্ব নিশ্চিত করে",
            "body_en": "Supports discipline, transparency and stability"
        },
        "sort_order": 26,
        "is_active": true,
        "icon": "fa-shield-halved"
    }
]
JSON, true, flags: JSON_THROW_ON_ERROR);
        foreach ($items as $item) {
            WebsiteItem::create($item);
        }
    }
}
