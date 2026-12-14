<?php

namespace Database\Seeders;

use App\Models\Designation;
use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\Organization;
use App\Models\Profession;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([MembershipTypeSeeder::class, ProfessionSeeder::class, DesignationSeeder::class, OrganizationSeeder::class, BangladeshGeographySeeder::class]);
        $professions = Profession::query()->get()->keyBy('name_en');
        $designations = Designation::query()->get()->keyBy('name_en');
        $organizations = Organization::query()->where('status', 'active')->orderBy('id')->get();
        $upazilas = GeographicArea::query()->where('type', 'upazila')->with('parent.parent')->orderBy('id')->get()
            ->filter(fn (GeographicArea $area): bool => $area->parent?->parent !== null)
            ->groupBy(fn (GeographicArea $area): int => $area->parent->parent->id)->values();
        $metropolitans = GeographicArea::query()->where('type', 'metropolitan')->orderBy('id')->get()->groupBy('parent_id');
        $roles = [
            ['Teacher', ['Assistant Teacher', 'Head Teacher', 'Lecturer', 'Assistant Professor', 'Principal']],
            ['Educational Institution Employee', ['Office Assistant', 'Accountant', 'Office Support Staff']],
            ['Librarian', ['Librarian', 'Assistant Librarian']],
            ['Laboratory Assistant', ['Laboratory Assistant']],
        ];

        DB::transaction(function () use ($professions, $designations, $organizations, $upazilas, $metropolitans, $roles): void {
            for ($index = 0; $index < 50; $index++) {
                $email = 'factory_member_'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT).'@sko.test';
                if (Member::withoutGlobalScope('user-access')->where('email', $email)->exists()) {
                    continue;
                }
                $divisionAreas = $upazilas[$index % $upazilas->count()];
                $area = $divisionAreas[intdiv($index, $upazilas->count()) % $divisionAreas->count()];
                $metro = $index % 2 === 0 ? $metropolitans->get($area->parent->parent->id)?->first() : null;
                [$profession, $positions] = $roles[$index % count($roles)];
                $position = $positions[intdiv($index, count($roles)) % count($positions)];
                Member::factory()->locatedIn($area, $metro)->create([
                    'email' => $email,
                    'profession_id' => $professions[$profession]->id,
                    'designation_id' => $designations[$position]->id,
                    'organization_id' => $organizations[$index % $organizations->count()]->id,
                    'member_type' => $profession === 'Teacher' ? 'general' : 'employee',
                    'qualification' => $profession === 'Teacher' ? 'স্নাতকোত্তর, বি.এড.' : ($profession === 'Librarian' ? 'গ্রন্থাগার ও তথ্যবিজ্ঞান ডিপ্লোমা' : 'উচ্চমাধ্যমিক'),
                ]);
            }
        });
    }
}
