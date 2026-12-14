<?php

namespace Database\Seeders;

use App\Models\Designation;
use Illuminate\Database\Seeder;

class DesignationSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Teacher' => 'শিক্ষক',
            'Head Teacher' => 'প্রধান শিক্ষক',
            'Assistant Head Teacher' => 'সহকারী প্রধান শিক্ষক',
            'Assistant Teacher' => 'সহকারী শিক্ষক',
            'Lecturer' => 'প্রভাষক',
            'Assistant Professor' => 'সহকারী অধ্যাপক',
            'Associate Professor' => 'সহযোগী অধ্যাপক',
            'Professor' => 'অধ্যাপক',
            'Principal' => 'অধ্যক্ষ',
            'Vice Principal' => 'উপাধ্যক্ষ',
            'Librarian' => 'গ্রন্থাগারিক',
            'Assistant Librarian' => 'সহকারী গ্রন্থাগারিক',
            'Accountant' => 'হিসাবরক্ষক',
            'Office Assistant' => 'অফিস সহকারী',
            'Laboratory Assistant' => 'গবেষণাগার সহকারী',
            'Office Support Staff' => 'অফিস সহায়ক',
        ] as $english => $bangla) {
            Designation::firstOrCreate(['name_en' => $english], ['name_bn' => $bangla]);
        }
    }
}
