<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(OrganizationTypeSeeder::class);
        foreach ([
            ['BSTA', 'বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি', "Bangladesh Secondary Teachers' Association", '2005-01-12', 'active'],
            ['BTA', 'বাংলাদেশ শিক্ষক সমিতি', "Bangladesh Teachers' Association", '2008-03-08', 'active'],
            ['BHTA', 'বাংলাদেশ প্রধান শিক্ষক সমিতি', "Bangladesh Head Teachers' Association", '2010-06-15', 'active'],
            ['BMTS', 'বাংলাদেশ মাদ্রাসা শিক্ষক সমিতি', "Bangladesh Madrasa Teachers' Association", '2012-09-20', 'pending'],
            ['ETA', 'কর্মচারী শিক্ষক সমিতি', "Employees and Teachers' Association", '2014-11-01', 'active'],
        ] as $index => [$acronym,$nameBn,$nameEn,$establishedAt,$status]) {
            Organization::firstOrCreate(['code' => 'ORG-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT)], [
                'name_bn' => $nameBn, 'name_en' => $nameEn, 'acronym' => $acronym, 'type' => 'associate',
                'established_at' => $establishedAt, 'status' => $status, 'show_on_website' => true,
                'description_bn' => $nameBn, 'description_en' => $nameEn,
                'settings' => array_fill_keys(Organization::SETTING_KEYS, false),
            ]);
        }
    }
}
