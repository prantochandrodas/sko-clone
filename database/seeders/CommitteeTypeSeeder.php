<?php

namespace Database\Seeders;

use App\Models\CommitteeType;
use Illuminate\Database\Seeder;

class CommitteeTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name_bn' => 'নির্বাহী কমিটি',
                'name_en' => 'Executive Committee',
                'icon' => 'fa-solid fa-users-gear',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name_bn' => 'উপদেষ্টা কমিটি',
                'name_en' => 'Advisory Committee',
                'icon' => 'fa-solid fa-user-tie',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name_bn' => 'আহ্বায়ক কমিটি',
                'name_en' => 'Convening Committee',
                'icon' => 'fa-solid fa-users',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name_bn' => 'সমন্বয় কমিটি',
                'name_en' => 'Coordination Committee',
                'icon' => 'fa-solid fa-people-arrows-left-right',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name_bn' => 'নির্বাচন কমিটি',
                'name_en' => 'Election Committee',
                'icon' => 'fa-solid fa-check-to-slot',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name_bn' => 'অর্থ ও হিসাব কমিটি',
                'name_en' => 'Finance and Accounts Committee',
                'icon' => 'fa-solid fa-calculator',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name_bn' => 'নিরীক্ষা কমিটি',
                'name_en' => 'Audit Committee',
                'icon' => 'fa-solid fa-file-invoice-dollar',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'name_bn' => 'শৃঙ্খলা কমিটি',
                'name_en' => 'Disciplinary Committee',
                'icon' => 'fa-solid fa-scale-balanced',
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'name_bn' => 'সদস্যপদ যাচাই কমিটি',
                'name_en' => 'Membership Review Committee',
                'icon' => 'fa-solid fa-user-check',
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'name_bn' => 'কল্যাণ কমিটি',
                'name_en' => 'Welfare Committee',
                'icon' => 'fa-solid fa-hand-holding-heart',
                'sort_order' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($types as $type) {
            CommitteeType::updateOrCreate(
                ['name_en' => $type['name_en']],
                $type
            );
        }
    }
}
