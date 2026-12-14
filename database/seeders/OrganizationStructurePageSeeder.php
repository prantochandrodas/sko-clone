<?php

namespace Database\Seeders;

use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;

class OrganizationStructurePageSeeder extends Seeder
{
    public function run(): void
    {
        if (WebsiteItem::where('type', 'org-structure')->exists()) {
            return;
        }
        $items = json_decode(<<<'JSON'
[
    {
        "type": "org-structure",
        "title_bn": "সাংগঠনিক কাঠামো",
        "title_en": "Organizational structure",
        "settings": {
            "group": "hero"
        },
        "sort_order": 1,
        "is_active": true,
        "subtitle_bn": "SKO এবং এর সহযোগী সংগঠনসমূহের কেন্দ্র থেকে তৃণমূল পর্যন্ত সাংগঠনিক বিন্যাস ও কমিটি কাঠামো",
        "subtitle_en": "The organizational levels and committees of SKO and its associate organizations, from the centre to local units.",
        "image_path": "assets/frontend/sko/assets/images/hero-banner.jpg"
    },
    {
        "type": "org-structure",
        "title_bn": "শিক্ষক কর্মচারী ঐক্য জোট (SKO)",
        "title_en": "Teacher Employee Unity Alliance (SKO)",
        "settings": {
            "group": "root"
        },
        "sort_order": 2,
        "is_active": true,
        "subtitle_bn": "কেন্দ্রীয় কমিটি",
        "subtitle_en": "Central committee",
        "icon": "fa-book-open"
    },
    {
        "type": "org-structure",
        "title_bn": "কেন্দ্রীয় কমিটি",
        "title_en": "Central committee",
        "settings": {
            "group": "level",
            "level": "central",
            "body_bn": "SKO-এর সর্বোচ্চ নীতি-নির্ধারণী কমিটি। সংগঠনের নীতি, কর্মসূচি ও সার্বিক সমন্বয় এখান থেকে পরিচালিত হয়।",
            "body_en": "The highest policy-making body coordinating organizational policies, programmes and activities.",
            "parent_bn": "সর্বোচ্চ স্তর",
            "parent_en": "Highest level",
            "icon_style": "solid"
        },
        "sort_order": 3,
        "is_active": true,
        "icon": "fa-users"
    },
    {
        "type": "org-structure",
        "title_bn": "সহযোগী সংগঠন",
        "title_en": "Associate organizations",
        "settings": {
            "group": "level",
            "level": "organizations",
            "body_bn": "বিভিন্ন শিক্ষক ও কর্মচারী সংগঠন, যারা SKO-এর সঙ্গে ঐক্যবদ্ধ হয়ে যৌথভাবে কাজ করে।",
            "body_en": "Teacher and educational employee organizations working together with SKO.",
            "parent_bn": "কেন্দ্রীয় কমিটি",
            "parent_en": "Central committee",
            "icon_style": "solid"
        },
        "sort_order": 4,
        "is_active": true,
        "icon": "fa-handshake"
    },
    {
        "type": "org-structure",
        "title_bn": "বিভাগীয় কমিটি",
        "title_en": "Divisional committees",
        "settings": {
            "group": "level",
            "level": "division",
            "body_bn": "বিভাগ পর্যায়ে সাংগঠনিক কার্যক্রম পরিচালনা এবং জেলা কমিটিগুলোর মধ্যে সমন্বয়।",
            "body_en": "Committees coordinating organizational activities at divisional level.",
            "parent_bn": "কেন্দ্রীয় কমিটি",
            "parent_en": "Associate organizations",
            "icon_style": "solid"
        },
        "sort_order": 5,
        "is_active": true,
        "icon": "fa-building"
    },
    {
        "type": "org-structure",
        "title_bn": "জেলা কমিটি",
        "title_en": "District committees",
        "settings": {
            "group": "level",
            "level": "district",
            "body_bn": "জেলা পর্যায়ে সদস্য ও কার্যক্রম সমন্বয় এবং উপজেলা/থানা কমিটিগুলোর তত্ত্বাবধান।",
            "body_en": "Committees coordinating members and activities at district level.",
            "parent_bn": "বিভাগীয় কমিটি",
            "parent_en": "Divisional committees",
            "icon_style": "solid"
        },
        "sort_order": 6,
        "is_active": true,
        "icon": "fa-city"
    },
    {
        "type": "org-structure",
        "title_bn": "উপজেলা / থানা কমিটি",
        "title_en": "Upazila and thana committees",
        "settings": {
            "group": "level",
            "level": "upazila",
            "body_bn": "উপজেলা বা থানা পর্যায়ে সংগঠন পরিচালনা এবং ইউনিয়ন/ওয়ার্ড কমিটির সঙ্গে সংযোগ রক্ষা।",
            "body_en": "Committees coordinating activities at upazila and thana level.",
            "parent_bn": "জেলা কমিটি",
            "parent_en": "District committees",
            "icon_style": "solid"
        },
        "sort_order": 7,
        "is_active": true,
        "icon": "fa-house-chimney"
    },
    {
        "type": "org-structure",
        "title_bn": "স্থানীয় ইউনিট কমিটি",
        "title_en": "Local unit committees",
        "settings": {
            "group": "level",
            "level": "unit",
            "body_bn": "তৃণমূল পর্যায়ে সদস্যদের সঙ্গে সরাসরি সংযোগ ও সেবা প্রদানের মূল স্তর।",
            "body_en": "Local units connecting members and delivering services at community level.",
            "parent_bn": "উপজেলা / থানা কমিটি",
            "parent_en": "Upazila and thana committees",
            "icon_style": "solid"
        },
        "sort_order": 8,
        "is_active": true,
        "icon": "fa-people-group"
    },
    {
        "type": "org-structure",
        "title_bn": "সারাদেশে সাংগঠনিক বিস্তৃতি",
        "title_en": "Organizational reach across Bangladesh",
        "settings": {
            "group": "map"
        },
        "sort_order": 9,
        "is_active": true,
        "image_path": "assets/frontend/sko/assets/images/map.webp"
    },
    {
        "type": "org-structure",
        "title_bn": "কমিটি গঠন নীতি",
        "title_en": "Committee formation policy",
        "settings": {
            "group": "policy-intro",
            "body_bn": "যেকোনো স্তরের কমিটি গঠিত হয় গঠনতন্ত্র অনুযায়ী, গণতান্ত্রিক প্রক্রিয়ায় এবং ওপরের স্তরের অনুমোদনক্রমে।",
            "body_en": "Committees are formed in accordance with the constitution, through democratic processes and approval from the higher organizational level."
        },
        "sort_order": 10,
        "is_active": true
    },
    {
        "type": "org-structure",
        "title_bn": "সদস্য সংগ্রহ ও যাচাই",
        "title_en": "Member registration and verification",
        "settings": {
            "group": "policy-step",
            "body_bn": "সংশ্লিষ্ট এলাকার যোগ্য শিক্ষক-কর্মচারীদের সদস্য হিসেবে নিবন্ধন ও যাচাই সম্পন্ন করা হয়।",
            "body_en": "Register and verify eligible teachers and educational employees in the relevant area."
        },
        "sort_order": 11,
        "is_active": true
    },
    {
        "type": "org-structure",
        "title_bn": "আহ্বায়ক কমিটি গঠন",
        "title_en": "Formation of a convening committee",
        "settings": {
            "group": "policy-step",
            "body_bn": "ওপরের স্তরের কমিটি সাময়িকভাবে আহ্বায়ক কমিটি গঠন করে দেয়।",
            "body_en": "The higher level appoints a temporary convening committee."
        },
        "sort_order": 12,
        "is_active": true
    },
    {
        "type": "org-structure",
        "title_bn": "সম্মেলন / কাউন্সিল",
        "title_en": "Conference and council",
        "settings": {
            "group": "policy-step",
            "body_bn": "সদস্যদের অংশগ্রহণে গণতান্ত্রিক পদ্ধতিতে পূর্ণাঙ্গ কমিটি চূড়ান্ত করা হয়।",
            "body_en": "Members participate in a democratic process to finalize the committee."
        },
        "sort_order": 13,
        "is_active": true
    },
    {
        "type": "org-structure",
        "title_bn": "অনুমোদন",
        "title_en": "Approval",
        "settings": {
            "group": "policy-step",
            "body_bn": "কমিটির সদস্য-তালিকা ও কাগজপত্র ওপরের স্তরের কমিটির কাছে জমা দিয়ে অনুমোদন নেওয়া হয়।",
            "body_en": "Submit the committee list and supporting documents to the higher level for approval."
        },
        "sort_order": 14,
        "is_active": true
    },
    {
        "type": "org-structure",
        "title_bn": "ঘোষণা ও প্রকাশ",
        "title_en": "Announcement and publication",
        "settings": {
            "group": "policy-step",
            "body_bn": "অনুমোদিত কমিটি আনুষ্ঠানিকভাবে ঘোষিত হয় এবং কমিটির তালিকায় প্রকাশ পায়।",
            "body_en": "The approved committee is formally announced and published."
        },
        "sort_order": 15,
        "is_active": true
    },
    {
        "type": "org-structure",
        "title_bn": "গণতান্ত্রিক প্রক্রিয়া",
        "title_en": "Democratic process",
        "settings": {
            "group": "principle",
            "body_bn": "সদস্যদের মতামতের ভিত্তিতে নেতৃত্ব নির্বাচন।",
            "body_en": "Choose leadership based on members opinions.",
            "icon_style": "solid"
        },
        "sort_order": 16,
        "is_active": true,
        "icon": "fa-check-to-slot"
    },
    {
        "type": "org-structure",
        "title_bn": "ক্রমোচ্চ অনুমোদন",
        "title_en": "Approval by the higher level",
        "settings": {
            "group": "principle",
            "body_bn": "নিচের স্তরের কমিটি ওপরের স্তরের অনুমোদনে কার্যকর হয়।",
            "body_en": "Lower level committees take effect after approval by the higher level.",
            "icon_style": "solid"
        },
        "sort_order": 17,
        "is_active": true,
        "icon": "fa-diagram-successor"
    },
    {
        "type": "org-structure",
        "title_bn": "প্রতিনিধিত্ব",
        "title_en": "Representation",
        "settings": {
            "group": "principle",
            "body_bn": "সংশ্লিষ্ট সহযোগী সংগঠনগুলোর অংশগ্রহণ নিশ্চিত করা।",
            "body_en": "Ensure participation by the relevant associate organizations.",
            "icon_style": "solid"
        },
        "sort_order": 18,
        "is_active": true,
        "icon": "fa-people-arrows"
    },
    {
        "type": "org-structure",
        "title_bn": "স্বচ্ছতা ও রেকর্ড",
        "title_en": "Transparency and records",
        "settings": {
            "group": "principle",
            "body_bn": "কমিটি গঠনের সকল তথ্য সংরক্ষণ ও প্রকাশ।",
            "body_en": "Maintain membership, meeting and committee records.",
            "icon_style": "solid"
        },
        "sort_order": 19,
        "is_active": true,
        "icon": "fa-folder-open"
    },
    {
        "type": "org-structure",
        "title_bn": "সভাপতি",
        "title_en": "President",
        "settings": {
            "group": "role",
            "body_bn": "কমিটির সভায় সভাপতিত্ব ও সার্বিক নেতৃত্ব প্রদান\nসিদ্ধান্ত বাস্তবায়নে দিকনির্দেশনা দেওয়া\nওপরের স্তরের কমিটির সঙ্গে সমন্বয় রক্ষা",
            "body_en": "Lead committee meetings and organizational activities.\nRepresent the organization and ensure implementation of decisions.",
            "icon_style": "solid"
        },
        "sort_order": 20,
        "is_active": true,
        "icon": "fa-user-tie"
    },
    {
        "type": "org-structure",
        "title_bn": "সাধারণ সম্পাদক",
        "title_en": "General secretary",
        "settings": {
            "group": "role",
            "body_bn": "দৈনন্দিন সাংগঠনিক কার্যক্রম পরিচালনা\nসভা আহ্বান ও কার্যবিবরণী সংরক্ষণ\nপ্রতিবেদন প্রস্তুত ও যোগাযোগ রক্ষা",
            "body_en": "Coordinate daily activities and implement committee decisions.\nMaintain organizational communication and records.",
            "icon_style": "solid"
        },
        "sort_order": 21,
        "is_active": true,
        "icon": "fa-file-signature"
    },
    {
        "type": "org-structure",
        "title_bn": "সহ-সভাপতি",
        "title_en": "Vice president",
        "settings": {
            "group": "role",
            "body_bn": "সভাপতির অনুপস্থিতিতে দায়িত্ব পালন\nনির্ধারিত কর্মসূচির তত্ত্বাবধান\nসদস্যদের সঙ্গে সংযোগ রক্ষায় সহায়তা",
            "body_en": "Assist the president and undertake delegated responsibilities.\nSupport organizational coordination.",
            "icon_style": "solid"
        },
        "sort_order": 22,
        "is_active": true,
        "icon": "fa-user-group"
    },
    {
        "type": "org-structure",
        "title_bn": "যুগ্ম সাধারণ সম্পাদক",
        "title_en": "Joint general secretary",
        "settings": {
            "group": "role",
            "body_bn": "সাধারণ সম্পাদককে কাজে সহায়তা\nনথিপত্র ও যোগাযোগে সহযোগিতা\nপ্রয়োজনে সাধারণ সম্পাদকের দায়িত্ব পালন",
            "body_en": "Assist the general secretary with coordination and assigned work.\nSupport organizational programmes.",
            "icon_style": "solid"
        },
        "sort_order": 23,
        "is_active": true,
        "icon": "fa-user-pen"
    },
    {
        "type": "org-structure",
        "title_bn": "সাংগঠনিক সম্পাদক",
        "title_en": "Organizing secretary",
        "settings": {
            "group": "role",
            "body_bn": "নতুন সদস্য সংগ্রহ ও কমিটি সম্প্রসারণ\nনিচের স্তরের কমিটির সঙ্গে সমন্বয়\nসাংগঠনিক কর্মসূচির পরিকল্পনা",
            "body_en": "Strengthen membership and organizational activities.\nCoordinate local committees and recruitment.",
            "icon_style": "solid"
        },
        "sort_order": 24,
        "is_active": true,
        "icon": "fa-sitemap"
    },
    {
        "type": "org-structure",
        "title_bn": "কোষাধ্যক্ষ",
        "title_en": "Treasurer",
        "settings": {
            "group": "role",
            "body_bn": "তহবিল ও হিসাব সংরক্ষণ\nআয়-ব্যয়ের স্বচ্ছ রেকর্ড রাখা\nনিয়মিত হিসাব-প্রতিবেদন উপস্থাপন",
            "body_en": "Maintain transparent financial records and accounts.\nPrepare financial statements and reports.",
            "icon_style": "solid"
        },
        "sort_order": 25,
        "is_active": true,
        "icon": "fa-wallet"
    },
    {
        "type": "org-structure",
        "title_bn": "নির্বাহী সদস্য",
        "title_en": "Executive member",
        "settings": {
            "group": "role",
            "body_bn": "সভায় অংশগ্রহণ ও মতামত প্রদান\nঅর্পিত দায়িত্ব যথাযথভাবে পালন\nকর্মসূচি বাস্তবায়নে সহযোগিতা",
            "body_en": "Participate in meetings and implement assigned activities.\nSupport members and organizational programmes.",
            "icon_style": "solid"
        },
        "sort_order": 26,
        "is_active": true,
        "icon": "fa-users-gear"
    },
    {
        "type": "org-structure",
        "title_bn": "মেয়াদ ও নিয়মাবলি",
        "title_en": "Terms and rules",
        "settings": {
            "group": "term-intro",
            "body_bn": "প্রতিটি কমিটি গঠনতন্ত্রে নির্ধারিত মেয়াদে দায়িত্ব পালন করে। মেয়াদ শেষে নতুন কমিটি গঠিত হয় এবং পুরোনো কমিটি সাবেক তালিকায় যুক্ত হয়।",
            "body_en": "Each committee serves for the term defined in the constitution. A new committee is formed when the term ends, and the previous committee is recorded in the former committee list."
        },
        "sort_order": 27,
        "is_active": true
    },
    {
        "type": "org-structure",
        "title_bn": "গঠন ও অনুমোদন",
        "title_en": "Formation",
        "settings": {
            "group": "lifecycle",
            "icon_style": "solid"
        },
        "sort_order": 28,
        "is_active": true,
        "subtitle_bn": "নতুন কমিটির যাত্রা শুরু",
        "subtitle_en": "Approval and announcement",
        "icon": "fa-flag"
    },
    {
        "type": "org-structure",
        "title_bn": "কার্যকর মেয়াদ",
        "title_en": "Activities",
        "settings": {
            "group": "lifecycle",
            "icon_style": "solid"
        },
        "sort_order": 29,
        "is_active": true,
        "subtitle_bn": "দায়িত্ব পালন ও কর্মসূচি",
        "subtitle_en": "Implementation and coordination",
        "icon": "fa-play"
    },
    {
        "type": "org-structure",
        "title_bn": "মেয়াদ পূর্তি",
        "title_en": "End of term",
        "settings": {
            "group": "lifecycle",
            "icon_style": "solid"
        },
        "sort_order": 30,
        "is_active": true,
        "subtitle_bn": "সম্মেলনের প্রস্তুতি",
        "subtitle_en": "Preparation for the next conference",
        "icon": "fa-hourglass-end"
    },
    {
        "type": "org-structure",
        "title_bn": "নতুন কমিটি",
        "title_en": "New committee",
        "settings": {
            "group": "lifecycle",
            "icon_style": "solid"
        },
        "sort_order": 31,
        "is_active": true,
        "subtitle_bn": "পুরোনো কমিটি সাবেক তালিকায়",
        "subtitle_en": "Record the outgoing committee in the former committee list",
        "icon": "fa-rotate"
    },
    {
        "type": "org-structure",
        "title_bn": "নির্ধারিত মেয়াদ",
        "title_en": "Defined term",
        "settings": {
            "group": "rule",
            "body_bn": "কমিটি গঠনতন্ত্রে নির্ধারিত সময়কাল পর্যন্ত দায়িত্ব পালন করবে।",
            "body_en": "Committees serve for the term specified in the constitution.",
            "icon_style": "solid"
        },
        "sort_order": 32,
        "is_active": true,
        "icon": "fa-clock"
    },
    {
        "type": "org-structure",
        "title_bn": "সময়মতো সম্মেলন",
        "title_en": "Timely conference",
        "settings": {
            "group": "rule",
            "body_bn": "মেয়াদ শেষ হওয়ার আগেই নতুন কমিটি গঠনের উদ্যোগ নিতে হবে।",
            "body_en": "Begin the process of forming a new committee before the current term expires.",
            "icon_style": "solid"
        },
        "sort_order": 33,
        "is_active": true,
        "icon": "fa-calendar-plus"
    },
    {
        "type": "org-structure",
        "title_bn": "নিয়মিত সভা",
        "title_en": "Regular meetings",
        "settings": {
            "group": "rule",
            "body_bn": "কমিটি নিয়মিত সভা করবে এবং কার্যবিবরণী সংরক্ষণ করবে।",
            "body_en": "Hold regular meetings and preserve the minutes.",
            "icon_style": "solid"
        },
        "sort_order": 34,
        "is_active": true,
        "icon": "fa-people-line"
    },
    {
        "type": "org-structure",
        "title_bn": "পদত্যাগ ও শূন্যপদ",
        "title_en": "Resignations and vacancies",
        "settings": {
            "group": "rule",
            "body_bn": "শূন্যপদ ওপরের স্তরের অনুমোদনক্রমে পূরণ করা হবে।",
            "body_en": "Fill vacancies with approval from the higher level.",
            "icon_style": "solid"
        },
        "sort_order": 35,
        "is_active": true,
        "icon": "fa-user-minus"
    },
    {
        "type": "org-structure",
        "title_bn": "হিসাব ও প্রতিবেদন",
        "title_en": "Accounts and reports",
        "settings": {
            "group": "rule",
            "body_bn": "আয়-ব্যয় ও কার্যক্রমের প্রতিবেদন নিয়মিত ওপরের স্তরে জমা দিতে হবে।",
            "body_en": "Submit financial and activity reports regularly to the higher level.",
            "icon_style": "solid"
        },
        "sort_order": 36,
        "is_active": true,
        "icon": "fa-file-invoice"
    },
    {
        "type": "org-structure",
        "title_bn": "শৃঙ্খলা",
        "title_en": "Discipline",
        "settings": {
            "group": "rule",
            "body_bn": "গঠনতন্ত্র বা সংগঠনের নীতি লঙ্ঘনে নিয়ম অনুযায়ী ব্যবস্থা নেওয়া হবে।",
            "body_en": "Handle breaches of the constitution and organizational policy according to the rules.",
            "icon_style": "solid"
        },
        "sort_order": 37,
        "is_active": true,
        "icon": "fa-gavel"
    },
    {
        "type": "org-structure",
        "title_bn": "সংগঠনের কেন্দ্রীয় নেতৃত্ব সম্পর্কে জানতে চান?",
        "title_en": "Want to know more about the central leadership?",
        "settings": {
            "group": "cta",
            "button_bn": "নেতৃত্ব দেখুন",
            "button_en": "View leadership"
        },
        "sort_order": 38,
        "is_active": true,
        "subtitle_bn": "সংগঠনের নেতৃত্ব ও দায়িত্বপ্রাপ্তদের তথ্য দেখুন",
        "subtitle_en": "View the organizations leadership and office bearers.",
        "link": "/leadership",
        "icon": "fa-users-viewfinder"
    }
]
JSON, true, 512, JSON_THROW_ON_ERROR);
        foreach ($items as $item) {
            WebsiteItem::create($item);
        }
    }
}
