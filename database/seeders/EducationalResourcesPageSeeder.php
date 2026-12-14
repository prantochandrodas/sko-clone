<?php

namespace Database\Seeders;

use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;

class EducationalResourcesPageSeeder extends Seeder
{
    public function run(): void
    {
        if (WebsiteItem::where('type', 'edu-resources')->exists()) {
            return;
        }

        $items = json_decode(<<<'JSON'
[
    {
        "type": "edu-resources",
        "title_bn": "শিক্ষা বিষয়ক ওয়েবসাইট ও লিংক",
        "title_en": "Educational Resources and Links",
        "subtitle_bn": "শিক্ষক, শিক্ষার্থী ও শিক্ষা প্রতিষ্ঠানের জন্য গুরুত্বপূর্ণ সরকারি, বেসরকারি ও তথ্যভিত্তিক লিংকের সমন্বিত সংগ্রহ",
        "subtitle_en": "A curated collection of government, non-government and informational links for teachers, students and educational institutions",
        "image_path": "assets/frontend/sko/assets/images/hero-banner.jpg",
        "settings": {
            "group": "hero"
        },
        "sort_order": 1,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "শিক্ষা মন্ত্রণালয়",
        "title_en": "Ministry of Education",
        "subtitle_bn": "মন্ত্রণালয়, নোটিশ, শিক্ষা নীতিমালা ও প্রজ্ঞাপন",
        "subtitle_en": "Ministry notices, education policies and government circulars",
        "link": "https://www.moedu.gov.bd",
        "icon": "fa-landmark",
        "settings": {
            "group": "resource",
            "icon_style": "solid",
            "categories": ["law", "institution", "scholarship", "international"],
            "levels": ["school", "college", "university"]
        },
        "sort_order": 2,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "মাধ্যমিক ও উচ্চশিক্ষা অধিদপ্তর",
        "title_en": "Directorate of Secondary and Higher Education",
        "subtitle_bn": "মাধ্যমিক ও উচ্চমাধ্যমিক এমপিও, নিয়োগ, বদলি ও কলেজ সেবা",
        "subtitle_en": "Secondary and higher secondary MPO, recruitment, transfer and college services",
        "link": "https://www.dshe.gov.bd",
        "icon": "fa-building-columns",
        "settings": {
            "group": "resource",
            "icon_style": "solid",
            "categories": ["teacher", "institution", "student", "scholarship"],
            "levels": ["school", "college", "university"]
        },
        "sort_order": 3,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "প্রাথমিক শিক্ষা অধিদপ্তর",
        "title_en": "Directorate of Primary Education",
        "subtitle_bn": "প্রাথমিক বিদ্যালয়, সহকারী শিক্ষক ও প্রাথমিক শিক্ষা সেবা",
        "subtitle_en": "Primary schools, assistant teachers and primary education services",
        "link": "https://www.dpe.gov.bd",
        "icon": "fa-children",
        "settings": {
            "group": "resource",
            "icon_style": "solid",
            "categories": ["teacher", "institution", "student", "curriculum"],
            "levels": ["school"]
        },
        "sort_order": 4,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "জাতীয় শিক্ষাক্রম ও পাঠ্যপুস্তক বোর্ড",
        "title_en": "National Curriculum and Textbook Board",
        "subtitle_bn": "পাঠ্যপুস্তক, সিলেবাস, কারিকুলাম ও ডিজিটাল ই-বুক",
        "subtitle_en": "Textbooks, syllabus, national curriculum and digital e-books",
        "link": "https://www.nctb.gov.bd",
        "icon": "fa-book-open",
        "settings": {
            "group": "resource",
            "icon_style": "solid",
            "categories": ["curriculum", "online", "student"],
            "levels": ["school", "college"]
        },
        "sort_order": 5,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "বাংলাদেশ শিক্ষা তথ্য ও পরিসংখ্যান ব্যুরো",
        "title_en": "Bangladesh Bureau of Educational Information and Statistics",
        "subtitle_bn": "শিক্ষা পরিসংখ্যান, জরিপ, তথ্যভাণ্ডার ও বার্ষিক প্রতিবেদন",
        "subtitle_en": "Education statistics, surveys, institutional database and annual reports",
        "link": "https://www.banbeis.gov.bd",
        "icon": "fa-chart-column",
        "settings": {
            "group": "resource",
            "icon_style": "solid",
            "categories": ["research", "institution"],
            "levels": ["school", "college", "university"]
        },
        "sort_order": 6,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "জাতীয় শিক্ষা ব্যবস্থাপনা একাডেমি (নায়েম)",
        "title_en": "National Academy for Educational Management (NAEM)",
        "subtitle_bn": "শিক্ষক ও শিক্ষা প্রশাসক প্রশিক্ষণ, গবেষণা ও পেশাগত উন্নয়ন",
        "subtitle_en": "Teacher and educational administrator training, research and professional development",
        "link": "https://www.naem.gov.bd",
        "icon": "fa-chalkboard-user",
        "settings": {
            "group": "resource",
            "icon_style": "solid",
            "categories": ["training", "research", "teacher"],
            "levels": ["school", "college"]
        },
        "sort_order": 7,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "বেসরকারি শিক্ষক নিবন্ধন ও প্রত্যয়ন কর্তৃপক্ষ (NTRCA)",
        "title_en": "Non-Government Teachers' Registration and Certification Authority",
        "subtitle_bn": "শিক্ষক নিবন্ধন পরীক্ষা, ফলাফল ও নিয়োগ সুপারিশ",
        "subtitle_en": "Teacher registration examinations, results and recruitment recommendations",
        "link": "https://www.ntrca.gov.bd",
        "icon": "fa-id-card",
        "settings": {
            "group": "resource",
            "icon_style": "solid",
            "categories": ["teacher", "law"],
            "levels": ["school", "college"]
        },
        "sort_order": 8,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "বাংলাদেশ বিশ্ববিদ্যালয় মঞ্জুরী কমিশন (UGC)",
        "title_en": "University Grants Commission of Bangladesh",
        "subtitle_bn": "উচ্চশিক্ষা, বিশ্ববিদ্যালয় অনুমোদন, গবেষণা ও বৃত্তি",
        "subtitle_en": "Higher education, university accreditation, research and scholarships",
        "link": "https://www.ugc.gov.bd",
        "icon": "fa-graduation-cap",
        "settings": {
            "group": "resource",
            "icon_style": "solid",
            "categories": ["institution", "research", "scholarship", "international"],
            "levels": ["university"]
        },
        "sort_order": 9,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "মাদ্রাসা শিক্ষা অধিদপ্তর",
        "title_en": "Directorate of Madrasah Education",
        "subtitle_bn": "মাদ্রাসা শিক্ষক-কর্মচারী এমপিও, প্রশাসন ও প্রজ্ঞাপন",
        "subtitle_en": "Madrasah teacher-employee MPO, administration and circulars",
        "link": "https://www.dme.gov.bd",
        "icon": "fa-mosque",
        "settings": {
            "group": "resource",
            "icon_style": "solid",
            "categories": ["teacher", "institution", "law"],
            "levels": ["school", "college"]
        },
        "sort_order": 10,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "শিক্ষক বাতায়ন",
        "title_en": "Teachers Portal (Shikkhok Batayon)",
        "subtitle_bn": "অনলাইন কনটেন্ট, মাল্টিমিডিয়া ক্লাস ও শিক্ষক কমিউনিটি",
        "subtitle_en": "Online teaching content, multimedia classrooms and teacher community",
        "link": "https://www.teachers.gov.bd",
        "icon": "fa-laptop-code",
        "settings": {
            "group": "resource",
            "icon_style": "solid",
            "categories": ["online", "teacher", "training", "curriculum"],
            "levels": ["school", "college"]
        },
        "sort_order": 11,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "শিক্ষার্থী সেবা",
        "title_en": "Student services",
        "subtitle_bn": "ভর্তি, ফলাফল, বৃত্তি, রেজিস্ট্রেশন",
        "subtitle_en": "Admission, results, scholarships and registration",
        "icon": "fa-graduation-cap",
        "settings": {
            "group": "category",
            "category": "student",
            "color": "blue",
            "icon_style": "solid"
        },
        "sort_order": 12,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "শিক্ষক সেবা",
        "title_en": "Teacher services",
        "subtitle_bn": "নিয়োগ, এমপিও, প্রশিক্ষণ",
        "subtitle_en": "Recruitment, MPO and teacher services",
        "icon": "fa-building-columns",
        "settings": {
            "group": "category",
            "category": "teacher",
            "color": "green",
            "icon_style": "solid"
        },
        "sort_order": 13,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "পাঠ্যক্রম ও বই",
        "title_en": "Curriculum and books",
        "subtitle_bn": "পাঠ্যপুস্তক, সিলেবাস, কারিকুলাম",
        "subtitle_en": "Textbooks, syllabus and curriculum",
        "icon": "fa-book-open",
        "settings": {
            "group": "category",
            "category": "curriculum",
            "color": "purple",
            "icon_style": "solid"
        },
        "sort_order": 14,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "অনলাইন শিক্ষা",
        "title_en": "Online education",
        "subtitle_bn": "ই-লার্নিং, ভিডিও ক্লাস, রিসোর্স",
        "subtitle_en": "E-learning, video classes and resources",
        "icon": "fa-laptop-code",
        "settings": {
            "group": "category",
            "category": "online",
            "color": "orange",
            "icon_style": "solid"
        },
        "sort_order": 15,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "গবেষণা ও পরিসংখ্যান",
        "title_en": "Research and statistics",
        "subtitle_bn": "শিক্ষা তথ্য, রিপোর্ট, সমীক্ষা",
        "subtitle_en": "Education data, reports and surveys",
        "icon": "fa-chart-line",
        "settings": {
            "group": "category",
            "category": "research",
            "color": "teal",
            "icon_style": "solid"
        },
        "sort_order": 16,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "প্রশিক্ষণ",
        "title_en": "Training",
        "subtitle_bn": "শিক্ষক প্রশিক্ষণ, CPD, TTC",
        "subtitle_en": "Teacher training, CPD and TTC",
        "icon": "fa-chalkboard-user",
        "settings": {
            "group": "category",
            "category": "training",
            "color": "red",
            "icon_style": "solid"
        },
        "sort_order": 17,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "শিক্ষা প্রতিষ্ঠান",
        "title_en": "Educational institutions",
        "subtitle_bn": "স্কুল, কলেজ, মাদ্রাসা, কারিগরি",
        "subtitle_en": "School, college, madrasah and technical",
        "icon": "fa-school",
        "settings": {
            "group": "category",
            "category": "institution",
            "color": "indigo",
            "icon_style": "solid"
        },
        "sort_order": 18,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "আইন ও নীতিমালা",
        "title_en": "Laws and policies",
        "subtitle_bn": "শিক্ষা সংক্রান্ত আইন ও বিধি",
        "subtitle_en": "Education acts, rules and policies",
        "icon": "fa-gavel",
        "settings": {
            "group": "category",
            "category": "law",
            "color": "yellow",
            "icon_style": "solid"
        },
        "sort_order": 19,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "বৃত্তি ও সহায়তা",
        "title_en": "Scholarships and aid",
        "subtitle_bn": "সরকারি ও বেসরকারি বৃত্তি",
        "subtitle_en": "Government and private scholarships",
        "icon": "fa-hand-holding-dollar",
        "settings": {
            "group": "category",
            "category": "scholarship",
            "color": "pink",
            "icon_style": "solid"
        },
        "sort_order": 20,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "আন্তর্জাতিক শিক্ষা",
        "title_en": "International education",
        "subtitle_bn": "উচ্চশিক্ষা, স্কলারশিপ, এমবেসি",
        "subtitle_en": "Higher study, international fellowships and embassies",
        "icon": "fa-globe",
        "settings": {
            "group": "category",
            "category": "international",
            "color": "cyan",
            "icon_style": "solid"
        },
        "sort_order": 21,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "শিক্ষা মন্ত্রণালয়ের নোটিশ",
        "title_en": "Ministry of Education notices",
        "link": "https://www.moedu.gov.bd",
        "icon": "fa-file-lines",
        "settings": {
            "group": "quick-link",
            "icon_style": "regular"
        },
        "sort_order": 22,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "বৃত্তি ও আর্থিক সহায়তা",
        "title_en": "Scholarships and financial aid",
        "link": "/educational-resources?category=scholarship",
        "icon": "fa-hand-holding-dollar",
        "settings": {
            "group": "quick-link",
            "icon_style": "solid"
        },
        "sort_order": 23,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "নতুন পাঠ্যক্রম ও সিলেবাস",
        "title_en": "New curriculum and syllabus",
        "link": "https://www.nctb.gov.bd",
        "icon": "fa-file-lines",
        "settings": {
            "group": "quick-link",
            "icon_style": "regular"
        },
        "sort_order": 24,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "শিক্ষক নিয়োগ সংক্রান্ত তথ্য",
        "title_en": "Teacher recruitment information",
        "link": "https://www.ntrca.gov.bd",
        "icon": "fa-user",
        "settings": {
            "group": "quick-link",
            "icon_style": "regular"
        },
        "sort_order": 25,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "প্রশিক্ষণ ও পেশাগত উন্নয়ন",
        "title_en": "Training and professional development",
        "link": "https://www.naem.gov.bd",
        "icon": "fa-person-chalkboard",
        "settings": {
            "group": "quick-link",
            "icon_style": "solid"
        },
        "sort_order": 26,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "শিক্ষা সংক্রান্ত আইন ও নীতিমালা",
        "title_en": "Education laws and policies",
        "link": "/educational-resources?category=law",
        "icon": "fa-scale-balanced",
        "settings": {
            "group": "quick-link",
            "icon_style": "solid"
        },
        "sort_order": 27,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "সংগঠনের গঠনতন্ত্র (PDF)",
        "title_en": "Organization constitution (PDF)",
        "link": "/constitution",
        "icon": "fa-file-pdf",
        "settings": {
            "group": "document",
            "icon_style": "regular"
        },
        "sort_order": 28,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "সদস্য নিবন্ধন নির্দেশিকা (PDF)",
        "title_en": "Member registration guide (PDF)",
        "link": "/assets/frontend/sko/assets/pdf/member-registration-guide.pdf",
        "icon": "fa-file-pdf",
        "settings": {
            "group": "document",
            "icon_style": "regular"
        },
        "sort_order": 29,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "বার্ষিক কার্যক্রম প্রতিবেদন (PDF)",
        "title_en": "Annual activity report (PDF)",
        "link": "/assets/frontend/sko/assets/pdf/annual-activity-report.pdf",
        "icon": "fa-file-pdf",
        "settings": {
            "group": "document",
            "icon_style": "regular"
        },
        "sort_order": 30,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "সদস্য হওয়ার নিয়মাবলি",
        "title_en": "Membership guidelines",
        "link": "/membership-guidelines",
        "icon": "fa-file-pdf",
        "settings": {
            "group": "document",
            "icon_style": "regular"
        },
        "sort_order": 31,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "২০০+",
        "title_en": "200+",
        "subtitle_bn": "গুরুত্বপূর্ণ লিংক",
        "subtitle_en": "Important links",
        "icon": "fa-link",
        "settings": {
            "group": "stat",
            "icon_style": "solid"
        },
        "sort_order": 32,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "১০+",
        "title_en": "10+",
        "subtitle_bn": "ক্যাটাগরি",
        "subtitle_en": "Categories",
        "icon": "fa-layer-group",
        "settings": {
            "group": "stat",
            "icon_style": "solid"
        },
        "sort_order": 33,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "২০+",
        "title_en": "20+",
        "subtitle_bn": "সরকারি সংস্থা",
        "subtitle_en": "Government agencies",
        "icon": "fa-building-columns",
        "settings": {
            "group": "stat",
            "icon_style": "solid"
        },
        "sort_order": 34,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "শিক্ষক ও শিক্ষার্থীদের",
        "title_en": "For teachers and students",
        "subtitle_bn": "জন্য বিশুদ্ধ রিসোর্স",
        "subtitle_en": "Curated reliable resources",
        "icon": "fa-book-open",
        "settings": {
            "group": "stat",
            "icon_style": "solid"
        },
        "sort_order": 35,
        "is_active": true
    },
    {
        "type": "edu-resources",
        "title_bn": "নিয়মিত আপডেট ও",
        "title_en": "Regularly updated and",
        "subtitle_bn": "যাচাইকৃত লিংক",
        "subtitle_en": "Verified links",
        "icon": "fa-shield-halved",
        "settings": {
            "group": "stat",
            "icon_style": "solid"
        },
        "sort_order": 36,
        "is_active": true
    }
]
JSON, true, 512, JSON_THROW_ON_ERROR);

        foreach ($items as $item) {
            WebsiteItem::create($item);
        }
    }
}
