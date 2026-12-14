<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $rows = [
            [
                'title_bn' => 'কেন্দ্রীয় বার্ষিক সাধারণ সভা (AGM)',
                'title_en' => 'Central Annual General Meeting (AGM)',
                'subtitle_bn' => 'সংগঠনের বার্ষিক কার্যক্রম, আয়-ব্যয় ও ভবিষ্যৎ পরিকল্পনা নিয়ে আলোচনা।',
                'subtitle_en' => 'Discussion on annual activities, income-expenditure and future plans of the organization.',
                'description_bn' => 'কেন্দ্রীয় কমিটির সকল সদস্য ও আমন্ত্রিত প্রতিনিধিদের নিয়ে বার্ষিক সাধারণ সভা অনুষ্ঠিত হবে।',
                'description_en' => 'The annual general meeting will be held with all central committee members and invited representatives.',
                'location_bn' => 'কেন্দ্রীয় কার্যালয়, ঢাকা',
                'location_en' => 'Central Office, Dhaka',
                'event_date' => $now->copy()->addDays(10)->toDateString(),
                'end_date' => null,
                'event_time' => '10:00:00',
                'is_featured' => 1,
            ],
            [
                'title_bn' => 'শিক্ষক সমাবেশ',
                'title_en' => 'Teachers Rally',
                'subtitle_bn' => 'শিক্ষকদের অধিকার ও মর্যাদা রক্ষায় কেন্দ্রীয় সমাবেশ।',
                'subtitle_en' => 'Central rally to protect the rights and dignity of teachers.',
                'description_bn' => 'দেশের বিভিন্ন জেলা থেকে শিক্ষক প্রতিনিধিরা এই সমাবেশে অংশ নেবেন।',
                'description_en' => 'Teacher representatives from different districts of the country will join this rally.',
                'location_bn' => 'জাতীয় প্রেসক্লাব, ঢাকা',
                'location_en' => 'National Press Club, Dhaka',
                'event_date' => $now->copy()->addDays(20)->toDateString(),
                'end_date' => null,
                'event_time' => '11:00:00',
                'is_featured' => 0,
            ],
            [
                'title_bn' => 'নবীন সদস্য অভ্যর্থনা ও প্রশিক্ষণ কর্মশালা',
                'title_en' => 'New Member Orientation and Training Workshop',
                'subtitle_bn' => 'নতুন সদস্যদের জন্য সংগঠন পরিচিতি ও দায়িত্ব বিষয়ক কর্মশালা।',
                'subtitle_en' => 'Workshop on organization introduction and responsibilities for new members.',
                'description_bn' => 'নতুন নিবন্ধিত সদস্যদের সংগঠনের গঠনতন্ত্র, নিয়মাবলি ও কার্যক্রম সম্পর্কে ধারণা দেওয়া হবে।',
                'description_en' => 'Newly registered members will be introduced to the constitution, rules and activities of the organization.',
                'location_bn' => 'সংগঠন প্রশিক্ষণ কেন্দ্র, ঢাকা',
                'location_en' => 'Organization Training Center, Dhaka',
                'event_date' => $now->copy()->addDays(30)->toDateString(),
                'end_date' => $now->copy()->addDays(31)->toDateString(),
                'event_time' => '09:30:00',
                'is_featured' => 0,
            ],
            [
                'title_bn' => 'বিভাগীয় মতবিনিময় সভা',
                'title_en' => 'Divisional Views Exchange Meeting',
                'subtitle_bn' => 'বিভাগীয় নেতৃবৃন্দের সাথে কেন্দ্রীয় নেতৃবৃন্দের মতবিনিময়।',
                'subtitle_en' => 'Views exchange between divisional leaders and central leaders.',
                'description_bn' => 'বিভাগীয় পর্যায়ের সমস্যা ও সম্ভাবনা নিয়ে আলোচনা করা হবে।',
                'description_en' => 'Problems and opportunities at the divisional level will be discussed.',
                'location_bn' => 'চট্টগ্রাম বিভাগীয় কার্যালয়',
                'location_en' => 'Chattogram Divisional Office',
                'event_date' => $now->copy()->addDays(45)->toDateString(),
                'end_date' => null,
                'event_time' => '15:00:00',
                'is_featured' => 0,
            ],
            [
                'title_bn' => 'সদস্য নিবন্ধন ক্যাম্পেইন',
                'title_en' => 'Member Registration Campaign',
                'subtitle_bn' => 'জেলা পর্যায়ে সদস্য নিবন্ধনে সহায়তা ও সচেতনতা কার্যক্রম।',
                'subtitle_en' => 'Support and awareness activities for member registration at district level.',
                'description_bn' => 'অনলাইনে সদস্য নিবন্ধনে সহায়তা দিতে জেলা কার্যালয়ে বিশেষ হেল্প ডেস্ক থাকবে।',
                'description_en' => 'A special help desk will be available at district offices to assist with online member registration.',
                'location_bn' => 'সকল জেলা কার্যালয়',
                'location_en' => 'All District Offices',
                'event_date' => $now->copy()->addDays(60)->toDateString(),
                'end_date' => $now->copy()->addDays(67)->toDateString(),
                'event_time' => '10:00:00',
                'is_featured' => 0,
            ],
            [
                'title_bn' => 'বিজয় দিবস আলোচনা সভা',
                'title_en' => 'Victory Day Discussion Meeting',
                'subtitle_bn' => 'মহান বিজয় দিবস উপলক্ষে আলোচনা সভা ও দোয়া মাহফিল।',
                'subtitle_en' => 'Discussion meeting and prayer on the occasion of the Great Victory Day.',
                'description_bn' => 'মহান বিজয় দিবস উপলক্ষে কেন্দ্রীয় কার্যালয়ে আলোচনা সভার আয়োজন করা হয়েছে।',
                'description_en' => 'A discussion meeting has been arranged at the central office on the occasion of the Great Victory Day.',
                'location_bn' => 'কেন্দ্রীয় কার্যালয়, ঢাকা',
                'location_en' => 'Central Office, Dhaka',
                'event_date' => $now->copy()->subDays(5)->toDateString(),
                'end_date' => null,
                'event_time' => '16:00:00',
                'is_featured' => 0,
            ],
        ];

        foreach ($rows as $index => $row) {
            $exists = DB::table('events')
                ->where('title_bn', $row['title_bn'])
                ->exists();

            DB::table('events')->updateOrInsert(
                ['title_bn' => $row['title_bn']],
                [
                    'title_en'       => $row['title_en'],
                    'subtitle_bn'    => $row['subtitle_bn'],
                    'subtitle_en'    => $row['subtitle_en'],
                    'description_bn' => $row['description_bn'],
                    'description_en' => $row['description_en'],
                    'location_bn'    => $row['location_bn'],
                    'location_en'    => $row['location_en'],
                    'image_path'     => null,
                    'link'           => null,
                    'event_date'     => $row['event_date'],
                    'end_date'       => $row['end_date'],
                    'event_time'     => $row['event_time'],
                    'is_featured'    => $row['is_featured'],
                    'sort_order'     => $index + 1,
                    'is_active'      => 1,
                    'updated_at'     => $now,
                ] + ($exists ? [] : ['created_at' => $now])
            );
        }
    }
}
