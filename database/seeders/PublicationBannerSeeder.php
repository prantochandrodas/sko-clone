<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicationBannerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('publication_banners')->updateOrInsert(
            ['id' => 1],
            [
                'title_bn'    => "পত্রিকা ও প্রকাশনা",
                'title_en'    => "Periodicals and Publications",
                'subtitle_bn' => "SKO-এর নিয়মিত পত্রিকা, ম্যাগাজিন, বিশেষ সংখ্যা ও অন্যান্য প্রকাশনা",
                'subtitle_en' => "SKO’s regular journals, magazines, special issues, and other publications",
                'banner_image' => 'uploads/publication-banners/images/SR6H4jWg8hV5D4fvXaxGhIqlkwztHrga2O6Y4zb5.png',
                'is_active'   => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]
        );
    }
}
