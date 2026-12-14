<?php

namespace Database\Seeders;

use App\Models\OathContent;
use Illuminate\Database\Seeder;

class OathContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            ['page.title', 'Page heading', 'সদস্য শপথনামা', 'Member Oath'],
            ['page.subtitle', 'Page heading', 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর সদস্য হিসেবে নৈতিক, পেশাগত ও সাংগঠনিক অঙ্গীকার', 'Ethical, professional and organizational commitment as a member of the Teachers and Employees Unity Alliance (SKO)'],
            ['document.title', 'Oath document', 'সদস্য শপথনামা', 'Member Oath'],
            ['name.label', 'Name field', 'আপনার নাম লিখুন', 'Enter your name'],
            ['name.help', 'Name field', '(ঐচ্ছিক — শপথনামায় বসবে ও প্রিন্টে আসবে)', '(Optional — appears in the oath and on printouts)'],
            ['name.placeholder', 'Name field', 'যেমন: মোঃ আব্দুর রহমান', 'Example: Md. Abdur Rahman'],
            ['intro.before', 'Oath text', 'আমি, ', 'I, '],
            ['intro.after', 'Oath text', ', শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর একজন সদস্য হিসেবে মহান আল্লাহর নিকট শপথ গ্রহণ করছি যে—', ', as a member of the Teachers and Employees Unity Alliance (SKO), solemnly pledge that—'],
            ['pledge.1', 'Pledge statements', 'আমি সংগঠনের সংবিধান, নীতিমালা ও সিদ্ধান্তসমূহ নিষ্ঠার সাথে মেনে চলব।', 'I will faithfully follow the constitution, policies and decisions of the organization.'],
            ['pledge.2', 'Pledge statements', 'শিক্ষা, শিক্ষক ও শিক্ষা প্রতিষ্ঠানের স্বার্থ রক্ষায় সর্বদা ঐক্যবদ্ধভাবে কাজ করব।', 'I will always work unitedly to protect the interests of education, teachers and educational institutions.'],
            ['pledge.3', 'Pledge statements', 'সংগঠনের মর্যাদা, সুনাম ও শৃঙ্খলা অক্ষুণ্ণ রাখতে সচেষ্ট থাকব।', 'I will strive to uphold the dignity, reputation and discipline of the organization.'],
            ['pledge.4', 'Pledge statements', 'সহকর্মী শিক্ষক-কর্মচারীদের প্রতি সৌহার্দ্য, শ্রদ্ধা ও সহযোগিতার মনোভাব বজায় রাখব।', 'I will maintain goodwill, respect and cooperation toward fellow teachers and employees.'],
            ['pledge.5', 'Pledge statements', 'কোনো রাজনৈতিক, ব্যক্তিগত বা সাম্প্রদায়িক স্বার্থে সংগঠনের নাম ব্যবহার করব না।', 'I will not use the organization’s name for political, personal or communal interests.'],
            ['pledge.6', 'Pledge statements', 'শিক্ষার মান উন্নয়ন, শিক্ষক-কর্মচারীদের অধিকার ও কল্যাণ প্রতিষ্ঠায় সক্রিয় ভূমিকা রাখব।', 'I will actively help improve education and advance teachers’ and employees’ rights and welfare.'],
            ['outro', 'Oath text', 'আমি এ অঙ্গীকার করছি যে, উপরোক্ত শপথের প্রতি আজীবন অনুগত থাকব এবং সংগঠনের লক্ষ্য ও উদ্দেশ্য বাস্তবায়নে সর্বাত্মক সহযোগিতা করব।', 'I pledge to remain faithful to these commitments throughout my life and to give my full cooperation in achieving the organization’s goals.'],
            ['signature.label', 'Signature labels', 'সদস্যের স্বাক্ষর', 'Member signature'],
            ['date.label', 'Signature labels', 'তারিখ', 'Date'],
        ];

        foreach ($contents as $sortOrder => [$key, $group, $contentBn, $contentEn]) {
            OathContent::query()->firstOrCreate(
                ['content_key' => $key],
                [
                    'group_name' => $group,
                    'content_bn' => $contentBn,
                    'content_en' => $contentEn,
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                ],
            );
        }
    }
}
