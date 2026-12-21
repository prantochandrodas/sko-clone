<?php

namespace Database\Seeders;

use App\Models\Committee;
use App\Models\CommitteeDesignation;
use App\Models\CommitteeLevel;
use App\Models\Member;
use Illuminate\Database\Seeder;

class CommitteeDetailsSeeder extends Seeder
{
    public function run(): void
    {
        $levelsByCode = CommitteeLevel::query()->pluck('id', 'code');
        $designationsByName = CommitteeDesignation::query()->get()->keyBy('name_bn');
        $sampleMembers = Member::withoutGlobalScope('user-access')->orderBy('id')->get();

        $designationOrder = [
            'সভাপতি',
            'সাধারণ সম্পাদক',
            'সহ-সভাপতি',
            'যুগ্ম সাধারণ সম্পাদক',
            'সাংগঠনিক সম্পাদক',
            'কোষাধ্যক্ষ',
            'প্রচার সম্পাদক',
            'দপ্তর সম্পাদক',
        ];

        $committees = Committee::query()->with(['committeeType', 'organization', 'committeeMembers'])->get();

        foreach ($committees as $idx => $committee) {
            $updates = [];

            if (! $committee->committee_level_id) {
                $typeName = strtolower((string) ($committee->committeeType?->name_en ?? ''));
                $levelCode = match (true) {
                    str_contains($typeName, 'central') => 'central',
                    str_contains($typeName, 'division') => 'division',
                    str_contains($typeName, 'metropolitan') => 'metropolitan',
                    str_contains($typeName, 'upazila'), str_contains($typeName, 'thana') => 'upazila',
                    str_contains($typeName, 'local') => 'local',
                    default => 'district',
                };
                if ($levelsByCode->has($levelCode)) {
                    $updates['committee_level_id'] = $levelsByCode->get($levelCode);
                }
            }

            if (! $committee->office_address) {
                $updates['office_address'] = $committee->organization?->address ?: '২৫/২, লেক সার্কাস রোড, ধানমন্ডি, ঢাকা-১২০৫';
                $updates['contact_phone'] = $committee->organization?->phone ?: '+880 1711-000000';
                $updates['contact_email'] = $committee->organization?->email ?: 'info@sko.example.edu.bd';
                $updates['contact_website'] = $committee->organization?->website ?: 'https://sko.example.edu.bd';
            }

            if ($updates !== []) {
                $committee->update($updates);
            }

            if ($sampleMembers->isNotEmpty() && $committee->committeeMembers->isEmpty()) {
                $count = min(count($designationOrder), $sampleMembers->count());
                $usedIds = [];

                for ($posIdx = 0; $posIdx < $count; $posIdx++) {
                    $member = $sampleMembers->get(($idx * 3 + $posIdx) % $sampleMembers->count());
                    if (! $member || in_array($member->id, $usedIds, true)) {
                        continue;
                    }
                    $usedIds[] = $member->id;

                    $desigLabel = $designationOrder[$posIdx];
                    $designation = $designationsByName->get($desigLabel);

                    $committee->committeeMembers()->create([
                        'member_id' => $member->id,
                        'committee_designation_id' => $designation?->id,
                        'designation_label' => $desigLabel,
                        'is_executive' => $designation ? $designation->category !== 'general' : true,
                        'is_top_leader' => $posIdx < 2,
                        'status' => 'active',
                        'sort_order' => $posIdx + 1,
                    ]);
                }
            }
        }
    }
}
