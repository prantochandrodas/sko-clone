<?php

namespace Database\Seeders;

use App\Models\MembershipGuideline;
use Illuminate\Database\Seeder;

class MembershipGuidelineSeeder extends Seeder
{
    public function run(): void
    {
        if (MembershipGuideline::query()->exists()) {
            return;
        }

        $items = [
            // Membership Types
            [
                'section' => 'type',
                'title_bn' => 'সাধারণ সদস্য',
                'title_en' => 'General Member',
                'subtitle_bn' => 'নির্ধারিত যোগ্যতাসম্পন্ন শিক্ষক ও কর্মচারী',
                'subtitle_en' => 'Teachers and staff with required eligibility',
                'icon' => 'fa-regular fa-user text-primary',
                'color_class' => 'bg-blue-light',
                'sort_order' => 1,
            ],
            [
                'section' => 'type',
                'title_bn' => 'জীবন সদস্য',
                'title_en' => 'Life Member',
                'subtitle_bn' => 'নির্ধারিত এককালীন ফি-এর বিনিময়ে',
                'subtitle_en' => 'Against a prescribed one-time fee',
                'icon' => 'fa-solid fa-users text-success',
                'color_class' => 'bg-green-light',
                'sort_order' => 2,
            ],
            [
                'section' => 'type',
                'title_bn' => 'সম্মানী সদস্য',
                'title_en' => 'Honorary Member',
                'subtitle_bn' => 'সংগঠনের অবদান রাখার স্বীকৃতিস্বরূপ',
                'subtitle_en' => 'In recognition of contributions to the organization',
                'icon' => 'fa-solid fa-award text-warning',
                'color_class' => 'bg-orange-light',
                'sort_order' => 3,
            ],

            // Eligibility Criteria
            [
                'section' => 'eligibility',
                'title_bn' => 'বাংলাদেশের কোনো স্বীকৃত শিক্ষা প্রতিষ্ঠানের শিক্ষক বা কর্মচারী হতে হবে।',
                'title_en' => 'Must be a teacher or employee of a recognized educational institution in Bangladesh.',
                'sort_order' => 1,
            ],
            [
                'section' => 'eligibility',
                'title_bn' => 'নির্ধারিত সহযোগী সংগঠনের সংবিধান ও উদ্দেশ্যের সঙ্গে একমত হতে হবে।',
                'title_en' => 'Must agree with the constitution and objectives of the designated associate organization.',
                'sort_order' => 2,
            ],
            [
                'section' => 'eligibility',
                'title_bn' => 'সৎ, নৈতিক ও পেশাগতভাবে প্রণোদিত হতে হবে।',
                'title_en' => 'Must be honest, ethical, and professionally motivated.',
                'sort_order' => 3,
            ],
            [
                'section' => 'eligibility',
                'title_bn' => 'সাংগঠনিক শৃঙ্খলা ও সিদ্ধান্ত মেনে চলার অঙ্গীকার থাকতে হবে।',
                'title_en' => 'Must commit to following organizational discipline and decisions.',
                'sort_order' => 4,
            ],

            // Required Documents
            [
                'section' => 'document',
                'title_bn' => 'জাতীয় পরিচয়পত্র (NID)-এর কপি',
                'title_en' => 'Copy of National ID (NID)',
                'sort_order' => 1,
            ],
            [
                'section' => 'document',
                'title_bn' => 'সাম্প্রতিক পাসপোর্ট সাইজের ছবি (JPG/PNG)',
                'title_en' => 'Recent passport-size photograph (JPG/PNG)',
                'sort_order' => 2,
            ],
            [
                'section' => 'document',
                'title_bn' => 'শিক্ষা প্রতিষ্ঠানের পরিচয়পত্র / নিয়োগপত্র / সনদ',
                'title_en' => 'Institution ID card / Appointment letter / Certificate',
                'sort_order' => 3,
            ],
            [
                'section' => 'document',
                'title_bn' => 'পেশাগত অভিজ্ঞতার প্রশংসাপত্র (প্রযোজ্য ক্ষেত্রে)',
                'title_en' => 'Professional experience certificate (where applicable)',
                'sort_order' => 4,
            ],
            [
                'section' => 'document',
                'title_bn' => 'অন্যান্য প্রাসঙ্গিক নথি (সংগঠনভেদে)',
                'title_en' => 'Other relevant documents (depending on the organization)',
                'sort_order' => 5,
            ],

            // Membership Fees
            [
                'section' => 'fee',
                'title_bn' => 'সাধারণ সদস্য',
                'title_en' => 'General Member',
                'subtitle_bn' => 'বার্ষিক ফি: ৫০০৳',
                'subtitle_en' => 'Annual Fee: 500 BDT',
                'sort_order' => 1,
            ],
            [
                'section' => 'fee',
                'title_bn' => 'জীবন সদস্য',
                'title_en' => 'Life Member',
                'subtitle_bn' => 'এককালীন ফি: ৫,০০০৳',
                'subtitle_en' => 'One-time Fee: 5,000 BDT',
                'sort_order' => 2,
            ],
            [
                'section' => 'fee',
                'title_bn' => 'নবায়ন ফি',
                'title_en' => 'Renewal Fee',
                'subtitle_bn' => 'প্রতি বছর: ২০০৳',
                'subtitle_en' => 'Per Year: 200 BDT',
                'sort_order' => 3,
            ],

            // Fee Notice
            [
                'section' => 'fee_note',
                'title_bn' => 'ফি-এর পরিমাণ সহযোগী সংগঠনভেদে ভিন্ন হতে পারে। বিস্তারিত জানতে সংশ্লিষ্ট সংগঠনের নিয়মাবলি দেখুন।',
                'title_en' => 'Fee amounts may vary by associate organization. Please check the respective organization guidelines for details.',
                'sort_order' => 1,
            ],

            // Responsibilities & Duties
            [
                'section' => 'responsibility',
                'title_bn' => 'সংগঠনের সংবিধান, নীতিমালা ও সিদ্ধান্ত মেনে চলা।',
                'title_en' => 'Adhering to the constitution, policies, and decisions of the organization.',
                'sort_order' => 1,
            ],
            [
                'section' => 'responsibility',
                'title_bn' => 'সাংগঠনিক কার্যক্রমে সক্রিয়ভাবে অংশগ্রহণ করা।',
                'title_en' => 'Actively participating in organizational activities.',
                'sort_order' => 2,
            ],
            [
                'section' => 'responsibility',
                'title_bn' => 'পেশাগত মর্যাদায়ন ও শিক্ষার উন্নয়নে কাজ করা।',
                'title_en' => 'Working for professional dignity and the development of education.',
                'sort_order' => 3,
            ],
            [
                'section' => 'responsibility',
                'title_bn' => 'সদস্য ফি নিয়মিত প্রদান করা।',
                'title_en' => 'Paying membership fees regularly.',
                'sort_order' => 4,
            ],
            [
                'section' => 'responsibility',
                'title_bn' => 'সংগঠনের মর্যাদা ও সুনাম রক্ষা করা।',
                'title_en' => 'Upholding the dignity and reputation of the organization.',
                'sort_order' => 5,
            ],

            // Registration Steps
            [
                'section' => 'step',
                'title_bn' => 'অনলাইনে আবেদন',
                'title_en' => 'Apply Online',
                'subtitle_bn' => 'ওয়েবসাইটের ‘সদস্য নিবন্ধন’ ফর্ম পূরণ করুন।',
                'subtitle_en' => 'Fill out the Member Registration form on the website.',
                'icon' => 'fa-regular fa-hand-pointer',
                'color_class' => 'bg-blue-light',
                'sort_order' => 1,
            ],
            [
                'section' => 'step',
                'title_bn' => 'নথি আপলোড',
                'title_en' => 'Upload Documents',
                'subtitle_bn' => 'প্রয়োজনীয় নথি ও ছবি আপলোড করুন।',
                'subtitle_en' => 'Upload required documents and photograph.',
                'icon' => 'fa-solid fa-cloud-arrow-up',
                'color_class' => 'bg-purple-light',
                'sort_order' => 2,
            ],
            [
                'section' => 'step',
                'title_bn' => 'ফি প্রদান',
                'title_en' => 'Pay Fee',
                'subtitle_bn' => 'নির্ধারিত সদস্য ফি অনলাইনে/নির্ধারিত মাধ্যমে জমা দিন।',
                'subtitle_en' => 'Submit the prescribed membership fee online or via designated channel.',
                'icon' => 'fa-solid fa-money-bill-transfer',
                'color_class' => 'bg-orange-light',
                'sort_order' => 3,
            ],
            [
                'section' => 'step',
                'title_bn' => 'আবেদন যাচাই',
                'title_en' => 'Application Verification',
                'subtitle_bn' => 'সংগঠন কর্তৃপক্ষ আপনার আবেদন যাচাই করবে।',
                'subtitle_en' => 'Organization authorities will verify your application.',
                'icon' => 'fa-regular fa-square-check',
                'color_class' => 'bg-green-light',
                'sort_order' => 4,
            ],
            [
                'section' => 'step',
                'title_bn' => 'অনুমোদন ও সদস্যপদ',
                'title_en' => 'Approval & Membership',
                'subtitle_bn' => 'অনুমোদনের পর আপনার সদস্যপদ সক্রিয় হবে।',
                'subtitle_en' => 'Your membership will become active upon approval.',
                'icon' => 'fa-solid fa-user-check',
                'color_class' => 'bg-teal-light',
                'sort_order' => 5,
            ],
            [
                'section' => 'step',
                'title_bn' => 'সদস্যপত্র গ্রহণ',
                'title_en' => 'Collect Certificate',
                'subtitle_bn' => 'ডিজিটাল সদস্যপত্র (QR সহ) ডাউনলোড করুন এবং প্রয়োজনে প্রিন্ট দিন।',
                'subtitle_en' => 'Download the digital membership card (with QR) and print if needed.',
                'icon' => 'fa-solid fa-id-card',
                'color_class' => 'bg-pink-light',
                'sort_order' => 6,
            ],

            // Important Instructions
            [
                'section' => 'instruction',
                'title_bn' => 'প্রতিটি ব্যক্তির একটি Central SKO Profile থাকবে।',
                'title_en' => 'Each individual will have one Central SKO Profile.',
                'sort_order' => 1,
            ],
            [
                'section' => 'instruction',
                'title_bn' => 'সহযোগী সংগঠনভেদে আলাদাভাবে সদস্যপদ গ্রহণ ও ফি প্রদান করতে হবে।',
                'title_en' => 'Membership and fees must be submitted separately for each associate organization.',
                'sort_order' => 2,
            ],
            [
                'section' => 'instruction',
                'title_bn' => 'অসত্য তথ্য প্রদান করলে আবেদন বাতিল হতে পারে।',
                'title_en' => 'Providing false information may result in cancellation of the application.',
                'sort_order' => 3,
            ],
            [
                'section' => 'instruction',
                'title_bn' => 'আবেদন পর্যবেক্ষণ ও অনুমোদন সম্পূর্ণভাবে সংগঠন কর্তৃপক্ষের এখতিয়ারভুক্ত।',
                'title_en' => 'Review and approval of applications remain strictly under the authority of the organization.',
                'sort_order' => 4,
            ],

            // CTA Card
            [
                'section' => 'cta',
                'title_bn' => 'এখনই সদস্য হোন',
                'title_en' => 'Become a Member Now',
                'subtitle_bn' => 'SKO এবং এর সহযোগী সংগঠনসমূহের সদস্য হয়ে শিক্ষক-কর্মচারী ঐক্য ও অধিকার রক্ষার আন্দোলনে যুক্ত হোন।',
                'subtitle_en' => 'Join SKO and its associate organizations in the movement for teacher-employee unity and rights protection.',
                'button_text_bn' => 'সদস্য নিবন্ধন করুন',
                'button_text_en' => 'Register as Member',
                'link' => '/registration',
                'icon' => 'fa-solid fa-laptop-file',
                'sort_order' => 1,
            ],
        ];

        foreach ($items as $item) {
            MembershipGuideline::query()->create([...$item, 'is_active' => true]);
        }
    }
}
