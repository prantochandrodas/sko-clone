<?php

namespace Database\Seeders;

use App\Models\VerificationWay;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class VerificationWaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['title_bn' => 'সদস্য নম্বর দিয়ে যাচাই করুন', 'title_en' => 'Verify by member number', 'sort_order' => 1],
            ['title_bn' => 'জাতীয় পরিচয়পত্র (NID) নম্বর দিয়ে যাচাই করুন', 'title_en' => 'Verify by National ID (NID) number', 'sort_order' => 2],
        ];

        foreach ($items as $item) {
            VerificationWay::firstOrCreate(
                ['title_en' => $item['title_en']],
                $item + ['icon' => 'fa-solid fa-check', 'is_active' => true]
            );
        }

        // Permissions (Spatie). Role-e assign korte bhulben na.
        foreach (['view', 'create', 'edit', 'delete'] as $action) {
            Permission::firstOrCreate(['name' => "verification-ways.$action", 'guard_name' => 'web']);
        }
    }
}
