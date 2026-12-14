<?php

namespace Database\Seeders;

use App\Models\VerificationImportance;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class VerificationImportanceSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title_bn' => 'সদস্যের পরিচয় ও বৈধতা নিশ্চিত করে',
                'title_en' => "Confirms a member's identity and validity",
                'icon' => 'fa-solid fa-shield-halved',
                'color' => 'green',
                'sort_order' => 1,
            ],
            [
                'title_bn' => 'সংগঠনের অনুমোদিত সদস্য কিনা তা যাচাই করা যায়',
                'title_en' => 'Checks whether someone is an approved member of the organization',
                'icon' => 'fa-solid fa-users',
                'color' => 'blue',
                'sort_order' => 2,
            ],
            [
                'title_bn' => 'সদস্যসেবা প্রাপ্তি ও সংগঠনের কার্যক্রমে অংশগ্রহণের জন্য প্রয়োজনীয়',
                'title_en' => 'Required to receive member services and take part in organization activities',
                'icon' => 'fa-solid fa-certificate',
                'color' => 'yellow',
                'sort_order' => 3,
            ],
        ];

        foreach ($items as $item) {
            VerificationImportance::firstOrCreate(['title_en' => $item['title_en']], $item + ['is_active' => true]);
        }

        foreach (['view', 'create', 'edit', 'delete'] as $action) {
            Permission::firstOrCreate(['name' => "verification-importances.$action", 'guard_name' => 'web']);
        }
    }
}
