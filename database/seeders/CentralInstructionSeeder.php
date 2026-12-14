<?php

namespace Database\Seeders;

use App\Models\CentralInstruction;
use App\Models\CentralInstructionCategory;
use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;

class CentralInstructionSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPageItems();

        if (CentralInstruction::query()->exists()) {
            return;
        }

        $categories = CentralInstructionCategory::query()->pluck('id', 'name_en');

        $items = [
            [
                'central_instruction_category_id' => $categories->get('Policy'),
                'target_scope' => 'central',
                'title_bn' => '২০২৬ সালের কেন্দ্রীয় বার্ষিক কর্মপরিকল্পনা (সংযোজিত)',
                'title_en' => 'Central Annual Action Plan 2026 (Revised)',
                'reference_no' => 'SKO/Dir-048/2026',
                'description_bn' => '<p>শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর ২০২৬ সালের বার্ষিক কর্মপরিকল্পনা অনুযায়ী সকল কেন্দ্রীয়, জেলা ও উপজেলা পর্যায়ে সাংগঠনিক, অধিকার আদায় ও কল্যাণমূলক কর্মসূচি বাস্তবায়নের জন্য এই নির্দেশনা জারি করা হলো।</p>',
                'description_en' => '<p>This directive is issued to implement the organizational, rights advocacy, and welfare programs under the SKO Central Annual Action Plan 2026 across central, district, and upazila levels.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/annual-activity-report.pdf',
                'issued_date' => '2026-11-10',
                'instruction_status' => 'active',
                'is_important' => true,
                'is_new' => true,
                'sort_order' => 1,
            ],
            [
                'central_instruction_category_id' => $categories->get('Circular'),
                'target_scope' => 'associate',
                'title_bn' => 'সহযোগী সংগঠনসমূহের সদস্যপদ নবায়ন সংক্রান্ত নির্দেশনা',
                'title_en' => 'Instructions on Membership Renewal of Associate Organizations',
                'reference_no' => 'SKO/Dir-047/2026',
                'description_bn' => '<p>SKO-এর সকল সহযোগী শিক্ষক-কর্মচারী সংগঠনকে নির্ধারিত সময়ের মধ্যে সদস্য তালিকা হালনাগাদ ও বার্ষিক সদস্যপদ নবায়ন সম্পন্ন করার অনুরোধ করা হলো।</p>',
                'description_en' => '<p>All associate teacher and employee organizations under SKO are requested to update member rosters and complete annual membership renewal on schedule.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/member-registration-guide.pdf',
                'issued_date' => '2026-11-05',
                'instruction_status' => 'active',
                'is_important' => true,
                'is_new' => false,
                'sort_order' => 2,
            ],
            [
                'central_instruction_category_id' => $categories->get('Organizational Instruction'),
                'target_scope' => 'district',
                'title_bn' => 'জেলা ও উপজেলা কমিটি গঠন ও পুনর্গঠন সংক্রান্ত নির্দেশনা',
                'title_en' => 'Instructions on District and Upazila Committee Formation and Reorganization',
                'reference_no' => 'SKO/Dir-046/2026',
                'description_bn' => '<p>গণতান্ত্রিক প্রক্রিয়ায় জেলা ও উপজেলা পর্যায়ের কমিটি গঠন ও অনুমোদনের জন্য কেন্দ্রীয় নির্দেশিকা অনুসরণ করার নির্দেশনা প্রদান করা হলো।</p>',
                'description_en' => '<p>All units are instructed to follow central guidelines for democratic formation and approval of district and upazila committees.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/sko-constitution.pdf',
                'issued_date' => '2026-10-28',
                'instruction_status' => 'active',
                'is_important' => true,
                'is_new' => false,
                'sort_order' => 3,
            ],
            [
                'central_instruction_category_id' => $categories->get('Events and Programs'),
                'target_scope' => 'central',
                'title_bn' => 'কেন্দ্রীয় সম্মেলন ২০২৬ আয়োজন ও প্রতিনিধি মনোনয়ন নির্দেশনা',
                'title_en' => 'Central Conference 2026 Arrangement and Delegate Nomination Instructions',
                'reference_no' => 'SKO/Dir-045/2026',
                'description_bn' => '<p>ঢাকায় অনুষ্ঠিতব্য কেন্দ্রীয় সম্মেলন ২০২৬-এ অংশগ্রহণের জন্য প্রতিটি জেলা ও মহানগর শাখা থেকে প্রতিনিধি তালিকা প্রেরণের নির্দেশনা।</p>',
                'description_en' => '<p>Instructions for district and metropolitan branches to submit delegate lists for participation in Central Conference 2026 in Dhaka.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/annual-activity-report.pdf',
                'issued_date' => '2026-10-20',
                'instruction_status' => 'active',
                'is_important' => true,
                'is_new' => false,
                'sort_order' => 4,
            ],
            [
                'central_instruction_category_id' => $categories->get('Membership Related'),
                'target_scope' => 'upazila',
                'title_bn' => 'সদস্য তথ্য হালনাগাদ ও ডিজিটাল নিবন্ধন কার্যক্রম',
                'title_en' => 'Member Information Update and Digital Registration Drive',
                'reference_no' => 'SKO/Dir-044/2026',
                'description_bn' => '<p>সকল শিক্ষা প্রতিষ্ঠানের শিক্ষক ও কর্মচারীদের তথ্য অনলাইন ডিজিটাল রেজিস্ট্রিতে যাচাই ও হালনাগাদ করার জন্য উপজেলা ইউনিটসমূহকে নির্দেশনা দেওয়া হলো।</p>',
                'description_en' => '<p>Upazila units are instructed to verify and update teacher and employee profiles from educational institutions in the online digital registry.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/member-registration-guide.pdf',
                'issued_date' => '2026-10-15',
                'instruction_status' => 'active',
                'is_important' => false,
                'is_new' => true,
                'sort_order' => 5,
            ],
            [
                'central_instruction_category_id' => $categories->get('Financial Instruction'),
                'target_scope' => 'district',
                'title_bn' => 'বার্ষিক বাজেট, চাঁদা আদায় ও কল্যাণ তহবিল নিরীক্ষা নির্দেশনা',
                'title_en' => 'Annual Budget, Subscription Collection and Welfare Fund Audit Guidelines',
                'reference_no' => 'SKO/Dir-043/2026',
                'description_bn' => '<p>আর্থিক স্বচ্ছতা নিশ্চিতকল্পে সকল জেলা ও সহযোগী শাখার আয়-ব্যয় বিবরণী ও কল্যাণ তহবিলের হিসাব কেন্দ্রীয় কোষাধ্যক্ষ দপ্তরে দাখিলের নির্দেশনা।</p>',
                'description_en' => '<p>To ensure financial transparency, all district and associate branches must submit income-expenditure statements and welfare fund records to the central treasury office.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/sko-constitution.pdf',
                'issued_date' => '2026-10-08',
                'instruction_status' => 'active',
                'is_important' => true,
                'is_new' => false,
                'sort_order' => 6,
            ],
            [
                'central_instruction_category_id' => $categories->get('Administrative Instruction'),
                'target_scope' => 'central',
                'title_bn' => 'শিক্ষা প্রতিষ্ঠানভিত্তিক দপ্তর পরিচালনা ও নথি সংরক্ষণ নির্দেশিকা',
                'title_en' => 'Institution-Based Office Management and Record Preservation Guidelines',
                'reference_no' => 'SKO/Dir-042/2026',
                'description_bn' => '<p>কেন্দ্রীয় ও আঞ্চলিক দপ্তরের সকল প্রজ্ঞাপন, রেজুলেশন ও সদস্য নথি ডিজিটাল আর্কাইভে সংরক্ষণের প্রশাসনিক নির্দেশনা।</p>',
                'description_en' => '<p>Administrative directive on preserving notices, meeting resolutions, and member records in the digital archive across central and regional offices.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/sko-constitution.pdf',
                'issued_date' => '2026-09-25',
                'instruction_status' => 'active',
                'is_important' => false,
                'is_new' => false,
                'sort_order' => 7,
            ],
            [
                'central_instruction_category_id' => $categories->get('Committee Related'),
                'target_scope' => 'upazila',
                'title_bn' => 'কার্যনির্বাহী কমিটির মাসিক সমন্বয় সভা ও কোরাম নীতিমালা',
                'title_en' => 'Executive Committee Monthly Coordination Meeting and Quorum Policy',
                'reference_no' => 'SKO/Dir-041/2026',
                'description_bn' => '<p>সকল উপজেলা ও থানা কার্যনির্বাহী কমিটিকে প্রতি মাসে নিয়মিত সমন্বয় সভা আয়োজন এবং সভার কার্যবিবরণী সংরক্ষণের নির্দেশনা।</p>',
                'description_en' => '<p>All upazila and thana executive committees are instructed to hold regular monthly coordination meetings and keep verified minutes.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/annual-activity-report.pdf',
                'issued_date' => '2026-09-12',
                'instruction_status' => 'active',
                'is_important' => false,
                'is_new' => false,
                'sort_order' => 8,
            ],
            [
                'central_instruction_category_id' => $categories->get('Others'),
                'target_scope' => 'associate',
                'title_bn' => 'পুরোনো প্রিন্টেড পরিচয়পত্র ব্যবহার সংক্রান্ত পূর্ববর্তী নির্দেশনা বাতিল প্রসঙ্গে',
                'title_en' => 'Cancellation of Previous Directive on Legacy Printed Identity Cards',
                'reference_no' => 'SKO/Dir-039/2025',
                'description_bn' => '<p>ডিজিটাল QR যাচাইকৃত সদস্য পরিচয়পত্র চালু হওয়ায় ২০২৪ সালের প্রিন্টেড পরিচয়পত্র সংক্রান্ত পূর্ববর্তী নির্দেশনাটি বাতিল ঘোষণা করা হলো।</p>',
                'description_en' => '<p>Following the launch of digital QR-verified member identity cards, the earlier 2024 directive on legacy printed cards is hereby cancelled.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/member-registration-guide.pdf',
                'issued_date' => '2025-12-18',
                'instruction_status' => 'cancelled',
                'is_important' => false,
                'is_new' => false,
                'sort_order' => 9,
            ],
            [
                'central_instruction_category_id' => $categories->get('Policy'),
                'target_scope' => 'central',
                'title_bn' => 'বেসরকারি শিক্ষা প্রতিষ্ঠানের শিক্ষক-কর্মচারী কল্যাণ ও অধিকার সনদ নীতিমালা',
                'title_en' => 'Welfare and Rights Charter Policy for Non-Government Educational Institution Staff',
                'reference_no' => 'SKO/Dir-038/2025',
                'description_bn' => '<p>সারা বাংলাদেশের এমপিওভুক্ত ও নন-এমপিও শিক্ষক-কর্মচারীদের ন্যায্য অধিকার, চাকরির নিরাপত্তা ও কল্যাণ সুবিধাসংক্রান্ত কেন্দ্রীয় নীতিমালা।</p>',
                'description_en' => '<p>Central policy framework on fair rights, job security, and welfare benefits for MPO and non-MPO teachers and staff across Bangladesh.</p>',
                'file_path' => 'assets/frontend/sko/assets/pdf/sko-constitution.pdf',
                'issued_date' => '2025-11-10',
                'instruction_status' => 'active',
                'is_important' => false,
                'is_new' => false,
                'sort_order' => 10,
            ],
        ];

        foreach ($items as $item) {
            CentralInstruction::create([...$item, 'is_active' => true]);
        }
    }

    private function seedPageItems(): void
    {
        if (WebsiteItem::query()->where('type', 'central-inst')->exists()) {
            return;
        }

        WebsiteItem::create([
            'type' => 'central-inst',
            'title_bn' => 'কেন্দ্রীয় নির্দেশনা',
            'title_en' => 'Central Instructions',
            'subtitle_bn' => 'SKO কর্তৃক জারিকৃত সকল নীতিমালা, নির্দেশনা, পরিপত্র ও কার্যক্রমের দিশা-নির্দেশ',
            'subtitle_en' => 'All policies, directives, circulars and operational guidelines issued by SKO',
            'image_path' => 'assets/frontend/sko/assets/images/hero-banner.jpg',
            'icon' => 'fa-solid fa-file-signature',
            'settings' => ['group' => 'hero'],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        WebsiteItem::create([
            'type' => 'central-inst',
            'title_bn' => 'নির্দেশিকা প্যাকেজ',
            'title_en' => 'Guideline Package',
            'subtitle_bn' => 'কেন্দ্রীয় নির্দেশনা সমূহের সমন্বিত সংকলন (হালনাগাদ সংস্করণ)',
            'subtitle_en' => 'Consolidated compilation of central instructions (latest edition)',
            'icon' => 'fa-solid fa-book',
            'link' => '/assets/frontend/sko/assets/pdf/sko-constitution.pdf',
            'settings' => ['group' => 'package'],
            'sort_order' => 2,
            'is_active' => true,
        ]);
    }
}
