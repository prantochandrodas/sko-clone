<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'settings.view' => [
                'group_name' => 'সিস্টেম সেটিংস',
                'name_bn' => 'সিস্টেম সেটিংস দেখা',
                'details_bn' => 'সিস্টেমের সাধারণ তথ্য, ব্র্যান্ডিং ও সংরক্ষিত পছন্দ দেখার অনুমতি।',
            ],
            'settings.edit' => [
                'group_name' => 'সিস্টেম সেটিংস',
                'name_bn' => 'সিস্টেম সেটিংস সম্পাদনা',
                'details_bn' => 'সিস্টেমের সাধারণ তথ্য, ব্র্যান্ডিং ও পছন্দ হালনাগাদ করার অনুমতি।',
            ],
            'dashboard.view' => [
                'group_name' => 'ড্যাশবোর্ড ও বিশ্লেষণ',
                'name_bn' => 'ড্যাশবোর্ড দেখা',
                'details_bn' => 'কেন্দ্রীয় ড্যাশবোর্ডে সংগঠনের কার্যক্রম, সদস্যপদ ও সারসংক্ষেপ দেখার অনুমতি।',
            ],
            'dashboard.central' => [
                'group_name' => 'ড্যাশবোর্ড ও বিশ্লেষণ',
                'name_bn' => 'কেন্দ্রীয় ড্যাশবোর্ড দেখা',
                'details_bn' => 'কেন্দ্রীয় ড্যাশবোর্ড দেখা পৃষ্ঠা ও তার মেনু দেখার অনুমতি।',
            ],
            'dashboard.organization' => [
                'group_name' => 'ড্যাশবোর্ড ও বিশ্লেষণ',
                'name_bn' => 'সংগঠন ড্যাশবোর্ড দেখা',
                'details_bn' => 'সংগঠন ড্যাশবোর্ড দেখা পৃষ্ঠা ও তার মেনু দেখার অনুমতি।',
            ],
            'dashboard.analytics' => [
                'group_name' => 'ড্যাশবোর্ড ও বিশ্লেষণ',
                'name_bn' => 'সদস্যপদ ও আর্থিক বিশ্লেষণ দেখা',
                'details_bn' => 'সদস্যপদ ও আর্থিক বিশ্লেষণ দেখা পৃষ্ঠা ও তার মেনু দেখার অনুমতি।',
            ],
            'users.view' => [
                'group_name' => 'ব্যবহারকারী ব্যবস্থাপনা',
                'name_bn' => 'ব্যবহারকারীর তালিকা দেখা',
                'details_bn' => 'সিস্টেমে সংরক্ষিত ব্যবহারকারীদের তালিকা, যোগাযোগের তথ্য ও বর্তমান অবস্থা দেখার অনুমতি।',
            ],
            'users.create' => [
                'group_name' => 'ব্যবহারকারী ব্যবস্থাপনা',
                'name_bn' => 'নতুন ব্যবহারকারী তৈরি',
                'details_bn' => 'ব্যক্তিগত তথ্য, যোগাযোগ ও অ্যাকাউন্টের তথ্য দিয়ে নতুন ব্যবহারকারী তৈরি করার অনুমতি।',
            ],
            'users.edit' => [
                'group_name' => 'ব্যবহারকারী ব্যবস্থাপনা',
                'name_bn' => 'ব্যবহারকারী সম্পাদনা',
                'details_bn' => 'ব্যবহারকারীর প্রোফাইল, অ্যাকাউন্টের তথ্য ও অবস্থা সম্পাদনা করার অনুমতি',
            ],
            'users.assign-roles' => [
                'group_name' => 'ব্যবহারকারী ব্যবস্থাপনা',
                'name_bn' => 'ব্যবহারকারীর ভূমিকা বরাদ্দ',
                'details_bn' => 'সংরক্ষিত ব্যবহারকারীদের অনুমোদিত ভূমিকা বরাদ্দ, পরিবর্তন অথবা প্রত্যাহার করার অনুমতি।',
            ],
            'roles.view' => [
                'group_name' => 'ভূমিকা ব্যবস্থাপনা',
                'name_bn' => 'ভূমিকার তালিকা দেখা',
                'details_bn' => 'ভূমিকা, বরাদ্দকৃত অনুমতি ও ব্যবহারকারীর সংখ্যা দেখার অনুমতি।',
            ],
            'roles.create' => [
                'group_name' => 'ভূমিকা ব্যবস্থাপনা',
                'name_bn' => 'নতুন ভূমিকা তৈরি',
                'details_bn' => 'নতুন ভূমিকা তৈরি এবং প্রাথমিক অনুমতি নির্ধারণ করার অনুমতি।',
            ],
            'roles.edit' => [
                'group_name' => 'ভূমিকা ব্যবস্থাপনা',
                'name_bn' => 'ভূমিকা সম্পাদনা',
                'details_bn' => 'বিদ্যমান ভূমিকার নাম ও বরাদ্দকৃত অনুমতি পরিবর্তন করার অনুমতি।',
            ],
            'roles.delete' => [
                'group_name' => 'ভূমিকা ব্যবস্থাপনা',
                'name_bn' => 'ভূমিকা মুছে ফেলা',
                'details_bn' => 'ব্যবহারকারী বরাদ্দ নেই এমন ভূমিকা মুছে ফেলার অনুমতি।',
            ],
            'permissions.view' => [
                'group_name' => 'অনুমতি ব্যবস্থাপনা',
                'name_bn' => 'অনুমতির তালিকা দেখা',
                'details_bn' => 'সিস্টেমের অনুমতির নাম, গ্রুপ, বিবরণ ও ভূমিকা অনুযায়ী বরাদ্দ দেখার অনুমতি।',
            ],
            'permissions.edit' => [
                'group_name' => 'অনুমতি ব্যবস্থাপনা',
                'name_bn' => 'কাস্টম অনুমতি সম্পাদনা',
                'details_bn' => 'বিদ্যমান কাস্টম অনুমতির নাম, গ্রুপ ও বিবরণ পরিবর্তন করার অনুমতি।',
            ],
            'permissions.delete' => [
                'group_name' => 'অনুমতি ব্যবস্থাপনা',
                'name_bn' => 'কাস্টম অনুমতি মুছে ফেলা',
                'details_bn' => 'ব্যবহার করা হচ্ছে না এমন কাস্টম অনুমতি মুছে ফেলার অনুমতি।',
            ],
        ];

        // One view permission per website submenu, named after the menu
        $menuNames = json_decode(file_get_contents(resource_path('lang/keywords.json')), true, 512, JSON_THROW_ON_ERROR);
        foreach (WebsiteItem::TYPES as $type => $title) {
            $menu = $menuNames[$title]['bn'] ?? $title;
            $permissions[WebsiteItem::viewPermission($type)] = ['group_name' => 'ওয়েবসাইট', 'name_bn' => $menu, 'details_bn' => '“'.$menu.'” মেনু ও তার তালিকা দেখার অনুমতি।'];
        }

        // Every other menu under "ওয়েবসাইট" in the sidebar is shown in the same group on the role page, named after the menu
        $websiteMenus = [
            'news' => 'সংবাদ',
            'notices' => 'নোটিশ',
            'notice-banners' => 'নোটিশ ব্যানার',
            'notice-categories' => 'নোটিশ ক্যাটাগরি',
            'publications-link' => 'প্রকাশনা লিংক',
            'events' => 'অনুষ্ঠান',
            'oath-contents' => 'শপথনামার লেখা',
            'membership-guidelines' => 'সদস্য হওয়ার নিয়মাবলি',
            'membership-guideline-banners' => 'সদস্যপদ নির্দেশিকা ব্যানার',
            'membership-types' => 'সদস্যপদের ধরন',
            'membership-steps' => 'সদস্যপদ নিবন্ধনের ধাপ',
            'membership-eligibilities' => 'সদস্য হওয়ার যোগ্যতা',
            'membership-documents' => 'প্রয়োজনীয় কাগজপত্র',
            'membership-fees' => 'সদস্য ফি',
            'membership-responsibilities' => 'সদস্যের দায়িত্ব ও কর্তব্য',
            'membership-instructions' => 'গুরুত্বপূর্ণ নির্দেশনা',
            'verify-member-banners' => 'সদস্য যাচাই ব্যানার',
            'verification-ways' => 'যাচাইয়ের উপায়',
            'verify-steps' => 'যাচাইয়ের ধাপসমূহ',
            'verification-importances' => 'যাচাইয়ের গুরুত্ব',
            'contact-banners' => 'যোগাযোগ ব্যানার',
            'contacts' => 'যোগাযোগ',
            'contact-messages' => 'যোগাযোগের বার্তা',
        ];
        $actionNames = ['view' => 'দেখা', 'create' => 'যোগ করা', 'edit' => 'সম্পাদনা', 'delete' => 'মুছে ফেলা'];

        foreach (
            [
                'pratyusher-alo' => ['প্রত্যুষের আলো ব্যবস্থাপনা', ['view' => 'প্রত্যুষের আলো তালিকা দেখা', 'create' => 'প্রত্যুষের আলো পিডিএফ আপলোড', 'edit' => 'প্রত্যুষের আলো সম্পাদনা', 'delete' => 'প্রত্যুষের আলো মুছে ফেলা']],
                'publications-link' => ['প্রকাশনা লিংক ব্যবস্থাপনা', ['view' => 'প্রকাশনার লিংক দেখা', 'edit' => 'প্রকাশনার লিংক সম্পাদনা']],
                'contact-banners' => ['যোগাযোগ ব্যানার', ['view' => 'যোগাযোগ ব্যানার দেখা', 'create' => 'যোগাযোগ ব্যানার যোগ করা', 'edit' => 'যোগাযোগ ব্যানার সম্পাদনা', 'delete' => 'যোগাযোগ ব্যানার মুছে ফেলা']],
                'contact-messages' => ['যোগাযোগের বার্তা', ['view' => 'যোগাযোগের বার্তা ও প্রেরকের তথ্য দেখা', 'edit' => 'যোগাযোগের বার্তা পঠিত বা সংরক্ষিত হিসেবে চিহ্নিত করা', 'delete' => 'যোগাযোগের বার্তা মুছে ফেলা']],
                'membership-guideline-banners' => [
                    'সদস্যপদ নির্দেশিকা ব্যানার ব্যবস্থাপনা',
                    [
                        'view' => 'সদস্যপদ নির্দেশিকা ব্যানারের তালিকা দেখা',
                        'create' => 'নতুন সদস্যপদ নির্দেশিকা ব্যানার তৈরি করা',
                        'edit' => 'সদস্যপদ নির্দেশিকা ব্যানার সম্পাদনা করা',
                        'delete' => 'সদস্যপদ নির্দেশিকা ব্যানার মুছে ফেলা',
                    ],
                ],
                'verification-ways' => [
                    'যাচাইকরণ পদ্ধতি ব্যবস্থাপনা',
                    [
                        'view' => 'যাচাইকরণ পদ্ধতির তালিকা দেখা',
                        'create' => 'নতুন যাচাইকরণ পদ্ধতি তৈরি করা',
                        'edit' => 'যাচাইকরণ পদ্ধতি সম্পাদনা করা',
                        'delete' => 'যাচাইকরণ পদ্ধতি মুছে ফেলা',
                    ],
                ],
                'verify-steps' => [
                    'সদস্য যাচাইয়ের ধাপসমূহ ব্যবস্থাপনা',
                    [
                        'view' => 'যাচাইয়ের ধাপসমূহের তালিকা দেখা',
                        'create' => 'নতুন যাচাইয়ের ধাপ যুক্ত করা',
                        'edit' => 'যাচাইয়ের ধাপের তথ্য সংশোধন করা',
                        'delete' => 'যাচাইয়ের ধাপ মুছে ফেলা',
                    ],
                ],
                'verification-importances' => [
                    'সদস্য যাচাইয়ের গুরুত্ব ব্যবস্থাপনা',
                    [
                        'view' => 'সদস্য যাচাইয়ের গুরুত্বের তালিকা দেখা',
                        'create' => 'নতুন সদস্য যাচাইয়ের গুরুত্ব যুক্ত করা',
                        'edit' => 'সদস্য যাচাইয়ের গুরুত্বের তথ্য সংশোধন করা',
                        'delete' => 'সদস্য যাচাইয়ের গুরুত্ব মুছে ফেলা',
                    ],
                ],
                'publication-banners' => [
                    'প্রকাশনা ব্যানার ব্যবস্থাপনা',
                    [
                        'view' => 'প্রকাশনা ব্যানারের তালিকা দেখা',
                        'create' => 'নতুন প্রকাশনা ব্যানার তৈরি করা',
                        'edit' => 'প্রকাশনা ব্যানার সম্পাদনা করা',
                        'delete' => 'প্রকাশনা ব্যানার মুছে ফেলা',
                    ],
                ],
                'notice-banners' => [
                    'নোটিশ ব্যানার ব্যবস্থাপনা',
                    [
                        'view' => 'নোটিশ ব্যানারের তালিকা দেখা',
                        'create' => 'নতুন নোটিশ ব্যানার তৈরি করা',
                        'edit' => 'নোটিশ ব্যানার সম্পাদনা করা',
                        'delete' => 'নোটিশ ব্যানার মুছে ফেলা',
                    ],
                ],
                'organization-banners' => [
                    'সংগঠন ব্যানার ব্যবস্থাপনা',
                    [
                        'view' => 'সংগঠন ব্যানারের তালিকা দেখা',
                        'create' => 'নতুন সংগঠন ব্যানার তৈরি করা',
                        'edit' => 'সংগঠন ব্যানার সম্পাদনা করা',
                        'delete' => 'সংগঠন ব্যানার মুছে ফেলা',
                    ],
                ],
                'verify-member-banners' => [
                    'সদস্য যাচাইকরণ ব্যানার ব্যবস্থাপনা',
                    [
                        'view' => 'সদস্য যাচাইকরণ ব্যানারের তালিকা দেখা',
                        'create' => 'নতুন সদস্য যাচাইকরণ ব্যানার তৈরি করা',
                        'edit' => 'সদস্য যাচাইকরণ ব্যানার সম্পাদনা করা',
                        'delete' => 'সদস্য যাচাইকরণ ব্যানার মুছে ফেলা',
                    ],
                ],
                'contacts' => [
                    'যোগাযোগ ব্যবস্থাপনা',
                    [
                        'view' => 'যোগাযোগের তথ্য ও বার্তার তালিকা দেখা',
                        'create' => 'নতুন যোগাযোগের তথ্য তৈরি করা',
                        'edit' => 'যোগাযোগের তথ্য সম্পাদনা করা',
                        'delete' => 'যোগাযোগের তথ্য মুছে ফেলা',
                    ],
                ],
                'organization-stats' => [
                    'সংগঠনের পরিসংখ্যান ব্যবস্থাপনা',
                    [
                        'view' => 'সংগঠনের পরিসংখ্যানের তালিকা দেখা',
                        'create' => 'নতুন সংগঠনের পরিসংখ্যান যুক্ত করা',
                        'edit' => 'সংগঠনের পরিসংখ্যানের তথ্য সংশোধন করা',
                        'delete' => 'সংগঠনের পরিসংখ্যান মুছে ফেলা',
                    ],
                ],
                'organization-objectives' => [
                    'সংগঠনের লক্ষ্য ও উদ্দেশ্য ব্যবস্থাপনা',
                    [
                        'view' => 'সংগঠনের লক্ষ্য ও উদ্দেশ্যের তালিকা দেখা',
                        'create' => 'নতুন লক্ষ্য ও উদ্দেশ্য যুক্ত করা',
                        'edit' => 'সংগঠনের লক্ষ্য ও উদ্দেশ্য সংশোধন করা',
                        'delete' => 'সংগঠনের লক্ষ্য ও উদ্দেশ্য মুছে ফেলা',
                    ],
                ],
                'committee-types' => [
                    'কমিটির ধরন ব্যবস্থাপনা',
                    [
                        'view' => 'কমিটির ধরনের তালিকা দেখা',
                        'create' => 'নতুন কমিটির ধরন তৈরি করা',
                        'edit' => 'কমিটির ধরন সম্পাদনা করা',
                        'delete' => 'কমিটির ধরন মুছে ফেলা',
                    ],
                ],
                'committee-levels' => [
                    'সাংগঠনিক স্তর ব্যবস্থাপনা',
                    [
                        'view' => 'সাংগঠনিক স্তরের তালিকা দেখা',
                        'create' => 'নতুন সাংগঠনিক স্তর তৈরি করা',
                        'edit' => 'সাংগঠনিক স্তর সম্পাদনা করা',
                        'delete' => 'সাংগঠনিক স্তর মুছে ফেলা',
                    ],
                ],
                'committee-designations' => [
                    'কমিটির পদবি ব্যবস্থাপনা',
                    [
                        'view' => 'কমিটির পদবির তালিকা দেখা',
                        'create' => 'নতুন কমিটির পদবি তৈরি করা',
                        'edit' => 'কমিটির পদবি সম্পাদনা করা',
                        'delete' => 'কমিটির পদবি মুছে ফেলা',
                    ],
                ],
                'committees' => [
                    'কমিটি ব্যবস্থাপনা',
                    [
                        'view' => 'কমিটির তালিকা দেখা',
                        'create' => 'নতুন কমিটি তৈরি করা',
                        'edit' => 'কমিটির তথ্য সম্পাদনা করা',
                        'approve' => 'কমিটি অনুমোদন বা প্রত্যাখ্যান করা',
                        'delete' => 'কমিটি মুছে ফেলা',
                    ],
                ],
                'committee-members' => ['কমিটির সদস্য তালিকা', ['view' => 'কমিটির সদস্য তালিকা দেখা']],
                'committee-applications' => ['কমিটি সদস্য আবেদন', ['view' => 'কমিটি সদস্য আবেদন তালিকা ও বিস্তারিত দেখা', 'create' => 'কমিটি সদস্য আবেদন করা', 'approve' => 'কমিটি সদস্য আবেদন অনুমোদন বা প্রত্যাখ্যান করা']],
                'news' => ['সংবাদ ব্যবস্থাপনা', ['view' => 'সংবাদ তালিকা দেখা', 'create' => 'নতুন সংবাদ তৈরি', 'edit' => 'সংবাদ সম্পাদনা ও প্রকাশ', 'delete' => 'সংবাদ মুছে ফেলা']],
                'events' => ['অনুষ্ঠান ব্যবস্থাপনা', ['view' => 'অনুষ্ঠান তালিকা দেখা', 'create' => 'নতুন অনুষ্ঠান তৈরি', 'edit' => 'অনুষ্ঠান সম্পাদনা ও প্রকাশ', 'delete' => 'অনুষ্ঠান মুছে ফেলা']],
                'notice-categories' => ['নোটিশ ক্যাটাগরি ব্যবস্থাপনা', ['view' => 'নোটিশ ক্যাটাগরি তালিকা দেখা', 'create' => 'নতুন নোটিশ ক্যাটাগরি তৈরি', 'edit' => 'নোটিশ ক্যাটাগরি সম্পাদনা', 'delete' => 'নোটিশ ক্যাটাগরি মুছে ফেলা']],
                'notices' => ['নোটিশ ব্যবস্থাপনা', ['view' => 'নোটিশ তালিকা দেখা', 'create' => 'নতুন নোটিশ তৈরি', 'edit' => 'নোটিশ সম্পাদনা ও প্রকাশ', 'delete' => 'নোটিশ মুছে ফেলা']],
                'central-instruction-categories' => ['কেন্দ্রীয় নির্দেশনা ক্যাটাগরি', ['view' => 'কেন্দ্রীয় নির্দেশনা ক্যাটাগরি তালিকা দেখা', 'create' => 'নতুন কেন্দ্রীয় নির্দেশনা ক্যাটাগরি তৈরি', 'edit' => 'কেন্দ্রীয় নির্দেশনা ক্যাটাগরি সম্পাদনা', 'delete' => 'কেন্দ্রীয় নির্দেশনা ক্যাটাগরি মুছে ফেলা']],
                'central-instructions' => ['কেন্দ্রীয় নির্দেশনা ব্যবস্থাপনা', ['view' => 'কেন্দ্রীয় নির্দেশনা তালিকা দেখা', 'create' => 'নতুন কেন্দ্রীয় নির্দেশনা তৈরি', 'edit' => 'কেন্দ্রীয় নির্দেশনা সম্পাদনা ও প্রকাশ', 'delete' => 'কেন্দ্রীয় নির্দেশনা মুছে ফেলা']],
                'publication-categories' => ['প্রকাশনা ক্যাটাগরি ব্যবস্থাপনা', ['view' => 'প্রকাশনা ক্যাটাগরি তালিকা দেখা', 'create' => 'নতুন প্রকাশনা ক্যাটাগরি তৈরি', 'edit' => 'প্রকাশনা ক্যাটাগরি সম্পাদনা', 'delete' => 'প্রকাশনা ক্যাটাগরি মুছে ফেলা']],
                'publications' => ['পত্রিকা ও প্রকাশনা ব্যবস্থাপনা', ['view' => 'প্রকাশনা তালিকা দেখা', 'create' => 'নতুন প্রকাশনা তৈরি', 'edit' => 'প্রকাশনা সম্পাদনা ও প্রকাশ', 'delete' => 'প্রকাশনা মুছে ফেলা']],
                'publication-subscribers' => ['প্রকাশনা সাবস্ক্রাইবার', ['view' => 'সাবস্ক্রাইবার তালিকা দেখা', 'delete' => 'সাবস্ক্রাইবার মুছে ফেলা']],
                'membership-guidelines' => ['সদস্য হওয়ার নিয়মাবলি', ['view' => 'নিয়মাবলি তালিকা দেখা', 'create' => 'নতুন নিয়মাবলি তৈরি', 'edit' => 'নিয়মাবলি সম্পাদনা', 'delete' => 'নিয়মাবলি মুছে ফেলা']],
                'website' => ['ওয়েবসাইট', ['create' => 'ওয়েবসাইটের নতুন তথ্য যোগ করা', 'edit' => 'ওয়েবসাইটের তথ্য সম্পাদনা এবং সক্রিয় করা', 'delete' => 'ওয়েবসাইটের তথ্য মুছে ফেলা']],
                'persons' => ['কেন্দ্রীয় ব্যক্তি ব্যবস্থাপনা', ['view' => 'কেন্দ্রীয় ব্যক্তির তালিকা ও প্রোফাইল দেখা', 'create' => 'ব্যক্তি যোগ ও আমদানি ফর্ম দেখা', 'edit' => 'ব্যক্তির প্রোফাইল সম্পাদনা ফর্ম দেখা']],
                'memberships' => [
                    'সদস্য ব্যবস্থাপনা',
                    [
                        'view' => 'সদস্য তালিকা ও বিস্তারিত দেখা',
                        // মেনু বন্ধ আছে বলে এই দুটি অনুমতি বাদ দেওয়া হয়েছে। মেনু আবার চালু করলে comment তুলে দিন
                        // এবং নিচের $retiredPermissions তালিকা থেকে নামটি মুছে দিন।
                        // 'verify' => 'সদস্য যাচাই পৃষ্ঠা দেখা',          // Member Search & Verification (/admin/member-verification)
                        // 'status' => 'সদস্যপদের অবস্থা ও মেয়াদ দেখা',   // Membership Status & Expiry (/admin/membership-status)
                    ],
                ],
                'member-documents' => ['সদস্য নথিপত্র', ['view' => 'সদস্যের নথিপত্র (ছবি ও এনআইডি) দেখা ও ডাউনলোড']],
                'membership-applications' => ['সদস্যপদ অনুমোদন ও নবায়ন', ['view' => 'সদস্যপদের আবেদন তালিকা দেখা', 'review' => 'সদস্যপদের আবেদন পর্যালোচনা ও সিদ্ধান্তের পৃষ্ঠা দেখা', 'decide' => 'প্রতিটি সংগঠনের সদস্যপদ আবেদন অনুমোদন, সংশোধন বা প্রত্যাখ্যান করা']],
                'member-requests' => ['সদস্য সেবা অনুরোধসমূহ', ['view' => 'সদস্যের সেবা অনুরোধ ও অভিযোগ দেখা', 'update' => 'সদস্যের সেবা অনুরোধ পর্যালোচনা ও অবস্থা হালনাগাদ করা']],
                'membership-payments' => ['পেমেন্ট যাচাইয়ের তালিকা', ['view' => 'সদস্যপদ পেমেন্ট যাচাইয়ের তালিকা দেখা']],
                'members' => ['সদস্য নিবন্ধন', ['view' => 'নিবন্ধিত সদস্য তালিকা ও তথ্য দেখা', 'print' => 'সদস্য তালিকা ও তথ্য প্রিন্ট', 'pdf' => 'সদস্য তালিকা ও তথ্য পিডিএফ ডাউনলোড']],
                'membership-types' => ['সদস্যপদের ধরন ব্যবস্থাপনা', ['view' => 'সদস্যপদের ধরন তালিকা দেখা', 'create' => 'সদস্যপদের ধরন তৈরি', 'edit' => 'সদস্যপদের ধরন সম্পাদনা', 'delete' => 'সদস্যপদের ধরন মুছে ফেলা']],
                'membership-steps' => [
                    'সদস্যপদ প্রক্রিয়ার ধাপ ব্যবস্থাপনা',
                    [
                        'view' => 'সদস্যপদ প্রক্রিয়ার ধাপের তালিকা দেখা',
                        'create' => 'নতুন সদস্যপদ প্রক্রিয়ার ধাপ তৈরি',
                        'edit' => 'সদস্যপদ প্রক্রিয়ার ধাপ সম্পাদনা',
                        'delete' => 'সদস্যপদ প্রক্রিয়ার ধাপ মুছে ফেলা',
                    ],
                ],
                'membership-eligibilities' => [
                    'সদস্যপদের যোগ্যতা ব্যবস্থাপনা',
                    [
                        'view' => 'সদস্যপদের যোগ্যতার তালিকা দেখা',
                        'create' => 'নতুন সদস্যপদের যোগ্যতা তৈরি',
                        'edit' => 'সদস্যপদের যোগ্যতা সম্পাদনা',
                        'delete' => 'সদস্যপদের যোগ্যতা মুছে ফেলা',
                    ],
                ],
                'membership-documents' => [
                    'সদস্যপদ সংক্রান্ত নথিপত্র ব্যবস্থাপনা',
                    [
                        'view' => 'সদস্যপদ সংক্রান্ত নথিপত্রের তালিকা দেখা',
                        'create' => 'নতুন সদস্যপদ সংক্রান্ত নথি যুক্ত করা',
                        'edit' => 'সদস্যপদ সংক্রান্ত নথি সম্পাদনা',
                        'delete' => 'সদস্যপদ সংক্রান্ত নথি মুছে ফেলা',
                    ],
                ],
                'membership-fees' => [
                    'সদস্যপদ ফি ব্যবস্থাপনা',
                    [
                        'view' => 'সদস্যপদ ফি তালিকা দেখা',
                        'create' => 'নতুন সদস্যপদ ফি নির্ধারণ',
                        'edit' => 'সদস্যপদ ফি সম্পাদনা',
                        'delete' => 'সদস্যপদ ফি মুছে ফেলা',
                    ],
                ],
                'membership-responsibilities' => [
                    'সদস্যদের দায়িত্ব ও কর্তব্য ব্যবস্থাপনা',
                    [
                        'view' => 'সদস্যদের দায়িত্ব ও কর্তব্যের তালিকা দেখা',
                        'create' => 'নতুন সদস্যদের দায়িত্ব ও কর্তব্য যুক্ত করা',
                        'edit' => 'সদস্যদের দায়িত্ব ও কর্তব্য সম্পাদনা',
                        'delete' => 'সদস্যদের দায়িত্ব ও কর্তব্য মুছে ফেলা',
                    ],
                ],
                'membership-instructions' => [
                    'সদস্যপদ সংক্রান্ত নির্দেশনা ব্যবস্থাপনা',
                    [
                        'view' => 'সদস্যপদ সংক্রান্ত নির্দেশনার তালিকা দেখা',
                        'create' => 'নতুন সদস্যপদ সংক্রান্ত নির্দেশনা যুক্ত করা',
                        'edit' => 'সদস্যপদ সংক্রান্ত নির্দেশনা সম্পাদনা',
                        'delete' => 'সদস্যপদ সংক্রান্ত নির্দেশনা মুছে ফেলা',
                    ],
                ],
                'oath-contents' => [
                    'শপথনামা ব্যবস্থাপনা',
                    [
                        'view' => 'শপথনামার লেখা দেখা',
                        'create' => 'শপথনামার লেখা যোগ করা',
                        'edit' => 'শপথনামার লেখা সম্পাদনা',
                        'delete' => 'শপথনামার লেখা মুছে ফেলা',
                    ],
                ],
                'professions' => ['পেশা ব্যবস্থাপনা', ['view' => 'পেশা তালিকা দেখা', 'create' => 'পেশা তৈরি', 'edit' => 'পেশা সম্পাদনা', 'delete' => 'পেশা মুছে ফেলা']],
                'designations' => ['পদবি ব্যবস্থাপনা', ['view' => 'পদবি তালিকা দেখা', 'create' => 'পদবি তৈরি', 'edit' => 'পদবি সম্পাদনা', 'delete' => 'পদবি মুছে ফেলা']],
                'translations' => ['ভাষা ব্যবস্থাপনা', ['view' => 'ভাষার শব্দতালিকা দেখা', 'edit' => 'বাংলা ও ইংরেজি অনুবাদ সম্পাদনা']],
                'organizations' => ['সংগঠন ব্যবস্থাপনা', ['view' => 'সংগঠন দেখা', 'create' => 'সংগঠন তৈরি', 'edit' => 'সংগঠন সম্পাদনা', 'delete' => 'সংগঠন মুছে ফেলা', 'status' => 'সংগঠন সক্রিয়করণ ও অবস্থা পরিবর্তন']],
                'organization-types' => ['সংগঠনের ধরন ব্যবস্থাপনা', ['view' => 'সংগঠনের ধরন তালিকা দেখা', 'create' => 'সংগঠনের ধরন তৈরি', 'edit' => 'সংগঠনের ধরন সম্পাদনা', 'delete' => 'সংগঠনের ধরন মুছে ফেলা']],
                'geography-division' => ['বিভাগ ব্যবস্থাপনা', ['view' => 'বিভাগ দেখা', 'create' => 'বিভাগ তৈরি', 'edit' => 'বিভাগ সম্পাদনা', 'delete' => 'বিভাগ মুছে ফেলা']],
                'geography-district' => ['জেলা ব্যবস্থাপনা', ['view' => 'জেলা দেখা', 'create' => 'জেলা তৈরি', 'edit' => 'জেলা সম্পাদনা', 'delete' => 'জেলা মুছে ফেলা']],
                'geography-upazila' => ['উপজেলা ব্যবস্থাপনা', ['view' => 'উপজেলা দেখা', 'create' => 'উপজেলা তৈরি', 'edit' => 'উপজেলা সম্পাদনা', 'delete' => 'উপজেলা মুছে ফেলা']],
                'geography-metropolitan' => ['মহানগর ব্যবস্থাপনা', ['view' => 'মহানগর দেখা', 'create' => 'মহানগর তৈরি', 'edit' => 'মহানগর সম্পাদনা', 'delete' => 'মহানগর মুছে ফেলা']],
                'units' => ['সাংগঠনিক ইউনিট', ['view' => 'ইউনিট দেখা', 'create' => 'ইউনিট তৈরি', 'edit' => 'ইউনিট সম্পাদনা', 'delete' => 'ইউনিট মুছে ফেলা']],
            ] as $module => [$group, $actions]
        ) {
            foreach ($actions as $action => $label) {
                $permissions[$module.'.'.$action] = ['group_name' => $group, 'name_bn' => $label, 'details_bn' => $label.' এবং সংশ্লিষ্ট প্রশাসনিক কার্যক্রম পরিচালনার অনুমতি।'];
                if (isset($websiteMenus[$module])) {
                    $permissions[$module.'.'.$action]['group_name'] = 'ওয়েবসাইট';
                    $permissions[$module.'.'.$action]['name_bn'] = $websiteMenus[$module].': '.$actionNames[$action];
                }
            }
        }

        // The "নিবন্ধিত সদস্য তালিকা" and "সদস্য যোগ করুন" menus: keep all their permissions in one group on the role page
        foreach (['members.view', 'members.print', 'members.pdf', 'persons.create', 'persons.edit'] as $name) {
            $permissions[$name]['group_name'] = 'সদস্য ব্যবস্থাপনা';
        }

        $created = [];
        foreach ($permissions as $name => $metadata) {
            $permission = Permission::query()->updateOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                [...$metadata, 'is_system' => true],
            );
            if ($permission->wasRecentlyCreated) {
                $created[] = $name;
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $legacyPermissions = [
            ...collect(['view', 'create', 'edit', 'delete'])->mapWithKeys(fn (string $action): array => ['profession-designations.'.$action => ['professions.'.$action, 'designations.'.$action]])->all(),
            // One shared geography permission became one per menu
            ...collect(['view', 'create', 'edit', 'delete'])->mapWithKeys(fn (string $action): array => ['geography.'.$action => array_map(fn (string $type): string => 'geography-'.$type.'.'.$action, ['division', 'district', 'upazila', 'metropolitan'])])->all(),
            'roles.manage' => ['roles.view', 'roles.create', 'roles.edit', 'roles.delete'],
            'permissions.manage' => ['permissions.view', 'permissions.edit', 'permissions.delete'],
            // One shared website view permission became one per submenu
            'website.view' => array_map(WebsiteItem::viewPermission(...), array_keys(WebsiteItem::TYPES)),
        ];

        foreach ($legacyPermissions as $legacyName => $actions) {
            $legacy = Permission::query()->where('name', $legacyName)->where('guard_name', 'web')->first();
            if (! $legacy) {
                continue;
            }
            foreach ($legacy->roles()->get() as $role) {
                $role->givePermissionTo($actions);
            }
            foreach ($legacy->users()->get() as $user) {
                $user->givePermissionTo($actions);
            }
            $legacy->delete();
        }

        // Permissions of menus that are hidden. Seeding deletes them (roles and users lose them too), so these
        // pages answer 403 until the menu is brought back.
        // To bring one back: uncomment it in the list above, remove its name here, then run this seeder again.
        $retiredPermissions = [
            'memberships.verify', // Member Search & Verification
            'memberships.status', // Membership Status & Expiry Management
        ];
        Permission::query()->where('guard_name', 'web')->whereIn('name', $retiredPermissions)->delete();

        // Only when a permission is new: whoever had access before keeps it
        $inherited = [
            'dashboard.central' => 'dashboard.view',
            'dashboard.organization' => 'dashboard.view',
            'dashboard.analytics' => 'dashboard.view',
            'committee-members.view' => 'committees.view',
            'committee-applications.view' => 'committees.view',
            'committee-applications.create' => 'committees.edit',
            'committee-applications.approve' => 'committees.approve',
        ];
        foreach (array_intersect_key($inherited, array_flip($created)) as $new => $old) {
            $source = Permission::query()->where('name', $old)->where('guard_name', 'web')->first();
            foreach ($source?->roles()->get() ?? [] as $role) {
                $role->givePermissionTo($new);
            }
            foreach ($source?->users()->get() ?? [] as $user) {
                $user->givePermissionTo($new);
            }
        }

        Role::findOrCreate('superadmin', 'web')->syncPermissions(
            Permission::query()->where('guard_name', 'web')->get(),
        );

        User::role('superadmin')->update(['access_scope' => 'all']);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
