<?php

namespace App\Services;

use App\Models\Committee;
use App\Models\CommitteeLevel;
use App\Models\GeographicArea;
use App\Models\Organization;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CommitteeGenerator
{
    /** @return array{created: int, skipped: int, total_expected: int} */
    public function generateForOrganization(Organization $organization): array
    {
        $levels = CommitteeLevel::query()
            ->whereIn('code', ['central', 'district', 'upazila'])
            ->get()
            ->keyBy('code');

        foreach (['central', 'district', 'upazila'] as $code) {
            if (! $levels->has($code)) {
                throw new RuntimeException("Required committee level [{$code}] is missing.");
            }
        }

        $centralLevel = $levels->get('central');
        $districtLevel = $levels->get('district');
        $upazilaLevel = $levels->get('upazila');

        $districts = GeographicArea::withoutGlobalScope('user-access')
            ->where('type', 'district')
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name_bn', 'name_en']);

        $upazilas = GeographicArea::withoutGlobalScope('user-access')
            ->where('type', 'upazila')
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name_bn', 'name_en']);

        $candidates = [];

        $candidates[] = [
            'committee_level_id' => $centralLevel->id,
            'name_bn' => 'কেন্দ্রীয় কমিটি',
            'name_en' => 'Central Committee',
        ];

        foreach ($districts as $district) {
            $candidates[] = [
                'committee_level_id' => $districtLevel->id,
                'name_bn' => trim($district->name_bn).' জেলা কমিটি',
                'name_en' => trim($district->name_en).' District Committee',
            ];
        }

        foreach ($upazilas as $upazila) {
            $candidates[] = [
                'committee_level_id' => $upazilaLevel->id,
                'name_bn' => trim($upazila->name_bn).' উপজেলা/থানা কমিটি',
                'name_en' => trim($upazila->name_en).' Upazila/Thana Committee',
            ];
        }

        $existingKeys = Committee::query()
            ->where('organization_id', $organization->id)
            ->whereIn('committee_level_id', [$centralLevel->id, $districtLevel->id, $upazilaLevel->id])
            ->get(['committee_level_id', 'name_bn'])
            ->mapWithKeys(fn (Committee $committee): array => [
                $committee->committee_level_id.'|'.$committee->name_bn => true,
            ]);

        $now = now();
        $rowsToInsert = [];

        foreach ($candidates as $candidate) {
            $key = $candidate['committee_level_id'].'|'.$candidate['name_bn'];
            if ($existingKeys->has($key)) {
                continue;
            }

            $rowsToInsert[] = [
                'organization_id' => $organization->id,
                'committee_type_id' => null,
                'committee_level_id' => $candidate['committee_level_id'],
                'name_bn' => $candidate['name_bn'],
                'name_en' => $candidate['name_en'],
                'committee_status' => 'current',
                'approval_status' => 'pending',
                'sort_order' => 0,
                'is_active' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rowsToInsert !== []) {
            DB::transaction(function () use ($rowsToInsert): void {
                foreach (array_chunk($rowsToInsert, 200) as $chunk) {
                    DB::table('committees')->insert($chunk);
                }
            });
        }

        $created = count($rowsToInsert);
        $totalExpected = count($candidates);

        return [
            'created' => $created,
            'skipped' => $totalExpected - $created,
            'total_expected' => $totalExpected,
        ];
    }

    /** @return array{organizations: int, created: int, skipped: int} */
    public function generateForAllOrganizations(): array
    {
        $organizations = Organization::withoutGlobalScope('user-access')
            ->orderBy('id')
            ->get();

        $totalCreated = 0;
        $totalSkipped = 0;

        foreach ($organizations as $organization) {
            $result = $this->generateForOrganization($organization);
            $totalCreated += $result['created'];
            $totalSkipped += $result['skipped'];
        }

        return [
            'organizations' => $organizations->count(),
            'created' => $totalCreated,
            'skipped' => $totalSkipped,
        ];
    }
}
