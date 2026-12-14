<?php

namespace Database\Seeders;

use App\Helpers\MembershipTypes;
use App\Models\MembershipType;
use Illuminate\Database\Seeder;

class MembershipTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'code'        => 'general',
                'name_bn'     => 'সাধারণ',
                'name_en'     => 'General',
                'subtitle_bn' => 'নির্ধারিত যোগ্যতাসম্পন্ন শিক্ষক ও কর্মচারী',
                'subtitle_en' => 'Teachers and staff with the prescribed qualifications',
                'icon'        => 'fa-regular fa-user',
                'color_class' => 'bg-blue-light',
            ],
            [
                'code'        => 'life',
                'name_bn'     => 'জীবন',
                'name_en'     => 'Life',
                'subtitle_bn' => 'নির্ধারিত এককালীন ফি-এর বিনিময়ে',
                'subtitle_en' => 'By paying the prescribed one-time fee',
                'icon'        => 'fa-solid fa-users',
                'color_class' => 'bg-green-light',
            ],
            [
                'code'        => 'honorary',
                'name_bn'     => 'সম্মানী',
                'name_en'     => 'Honorary',
                'subtitle_bn' => 'সংগঠনে অবদান রাখার স্বীকৃতিস্বরূপ',
                'subtitle_en' => 'In recognition of contribution to the organization',
                'icon'        => 'fa-solid fa-award',
                'color_class' => 'bg-orange-light',
            ],
            [
                'code'        => 'associate',
                'name_bn'     => 'সহযোগী',
                'name_en'     => 'Associate',
                'subtitle_bn' => null,
                'subtitle_en' => null,
                'icon'        => 'fa-solid fa-circle-check',
                'color_class' => null,
            ],
            [
                'code'        => 'employee',
                'name_bn'     => 'কর্মচারী',
                'name_en'     => 'Employee',
                'subtitle_bn' => null,
                'subtitle_en' => null,
                'icon'        => 'fa-solid fa-circle-check',
                'color_class' => null,
            ],
        ];

        foreach ($types as $i => $type) {
            MembershipType::updateOrCreate(
                ['code' => $type['code']],
                $type + ['sort_order' => $i + 1, 'is_active' => true]
            );
        }

        app(MembershipTypes::class)->forget();
    }
}
