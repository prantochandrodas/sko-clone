<?php

namespace Database\Seeders;

use App\Models\OrganizationType;
use Illuminate\Database\Seeder;

class OrganizationTypeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['associate' => ['সহযোগী সংগঠন', 'Associate organization'], 'professional' => ['পেশাজীবী সংগঠন', 'Professional organization'], 'regional' => ['আঞ্চলিক সংগঠন', 'Regional organization']] as $code => [$bn,$en]) {
            OrganizationType::firstOrCreate(['code' => $code], ['name_bn' => $bn, 'name_en' => $en]);
        }
    }
}
