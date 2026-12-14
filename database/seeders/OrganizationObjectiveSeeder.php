<?php

namespace Database\Seeders;

use App\Models\OrganizationObjective;
use Illuminate\Database\Seeder;

class OrganizationObjectiveSeeder extends Seeder
{
    public function run(): void
    {
        $organizationId = 1;

        $objectives = [
            [
                'title_bn' => 'শিক্ষক ও কর্মচারীদের ন্যায্য অধিকার এবং পেশাগত মর্যাদা রক্ষা ও সমুন্নত রাখা।',
                'title_en' => 'Protect and advance the legitimate rights and professional dignity of teachers and employees.',
                'icon' => 'fa-solid fa-circle-check',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title_bn' => 'শিক্ষার মানোন্নয়ন এবং একটি অন্তর্ভুক্তিমূলক শিক্ষাব্যবস্থা গড়ে তুলতে সমন্বিত ভূমিকা পালন করা।',
                'title_en' => 'Play a coordinated role in improving education quality and building an inclusive education system.',
                'icon' => 'fa-solid fa-circle-check',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title_bn' => 'শিক্ষক ও শিক্ষা সংশ্লিষ্ট কর্মীদের পেশাগত দক্ষতা বৃদ্ধির লক্ষ্যে প্রশিক্ষণ কর্মসূচি আয়োজন করা।',
                'title_en' => 'Organize training programs to enhance professional skills of teachers and educational staff.',
                'icon' => 'fa-solid fa-circle-check',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title_bn' => 'গবেষণা পরিচালনা করা এবং জাতীয় শিক্ষানীতি বিষয়ে গঠনমূলক সুপারিশ প্রদান করা।',
                'title_en' => 'Conduct research and provide constructive recommendations on national education policies.',
                'icon' => 'fa-solid fa-circle-check',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title_bn' => 'সদস্যদের কল্যাণ, পারস্পরিক সহযোগিতা এবং সাংগঠনিক ঐক্য সুদৃঢ় করা।',
                'title_en' => 'Strengthen member welfare, mutual cooperation and organizational unity.',
                'icon' => 'fa-solid fa-circle-check',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($objectives as $objective) {
            OrganizationObjective::updateOrCreate(
                [
                    'organization_id' => $organizationId,
                    'title_en' => $objective['title_en'],
                ],
                array_merge($objective, [
                    'organization_id' => $organizationId,
                ])
            );
        }
    }
}
