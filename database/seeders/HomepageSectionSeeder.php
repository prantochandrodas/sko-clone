<?php

namespace Database\Seeders;

use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;

class HomepageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $image = 'assets/frontend/sko/assets/images/meeting.jpg';
        $groups = [
            'video' => [['title_bn' => 'শিক্ষক কর্মচারী ঐক্য জোটের কেন্দ্রীয় সভা', 'title_en' => 'SKO central teacher employee meeting', 'image_path' => $image, 'link' => 'https://www.youtube.com/watch?v=ydPnHpPOMg0']],
            'event' => [
                ['title_bn' => 'কেন্দ্রীয় শিক্ষক কর্মশালা', 'title_en' => 'Central teacher workshop', 'subtitle_bn' => 'শিক্ষার মান উন্নয়ন ও পেশাগত বিকাশ', 'subtitle_en' => 'Education quality and professional development', 'settings' => ['date' => today()->addDays(7)->toDateString(), 'time' => '10:00', 'location_bn' => 'জাতীয় শিক্ষক ভবন, ঢাকা', 'location_en' => 'National Teachers Building, Dhaka']],
                ['title_bn' => 'বিভাগীয় সমন্বয় সভা', 'title_en' => 'Divisional coordination meeting', 'subtitle_bn' => 'ঢাকা বিভাগের শিক্ষক কর্মচারী সংগঠন', 'subtitle_en' => 'Teacher employee organizations of Dhaka division', 'settings' => ['date' => today()->addDays(14)->toDateString(), 'time' => '11:00', 'location_bn' => 'ঢাকা বিভাগীয় কার্যালয়', 'location_en' => 'Dhaka divisional office']],
            ],
            'statistic' => [
                ['title_bn' => 'মোট সদস্য', 'title_en' => 'Total members', 'icon' => 'fa-users', 'settings' => ['source' => 'members']],
                ['title_bn' => 'সহযোগী সংগঠন', 'title_en' => 'Associate organizations', 'icon' => 'fa-school', 'settings' => ['source' => 'organizations']],
                ['title_bn' => 'জেলা কমিটি', 'title_en' => 'District committees', 'icon' => 'fa-network-wired', 'settings' => ['source' => 'district-units']],
                ['title_bn' => 'উপজেলা ও থানা কমিটি', 'title_en' => 'Upazila and thana committees', 'icon' => 'fa-location-dot', 'settings' => ['source' => 'upazila-units']],
                ['title_bn' => 'বিভাগীয় কমিটি', 'title_en' => 'Division committees', 'icon' => 'fa-users-rectangle', 'settings' => ['source' => 'division-units']],
            ],
        ];
        foreach ($groups as $type => $items) {
            if (WebsiteItem::where('type', $type)->exists()) {
                continue;
            }
            foreach ($items as $index => $item) {
                WebsiteItem::create(['type' => $type, 'sort_order' => $index + 1, 'is_active' => true, ...$item]);
            }
        }
    }
}
