<?php

namespace Database\Seeders;

use App\Models\Committee;
use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\WebsiteItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CommitteeSeeder extends Seeder
{
    private const ORGANIZATION_ID = 1;

    private const TYPES = [
        'central' => 1,
        'division' => 2,
        'district' => 3,
        'upazila' => 4,
        'local' => 4,
    ];

    public function run(): void
    {
        $this->call(BangladeshGeographySeeder::class);
        $this->seedHero();

        $typeIds = array_unique(array_values(self::TYPES));
        $found = DB::table('committee_types')->whereIn('id', $typeIds)->count();

        if ($found !== count($typeIds)) {
            throw new RuntimeException('Some IDs are missing in committee_types. Check CommitteeSeeder::TYPES.');
        }

        $divisions = GeographicArea::withoutGlobalScope('user-access')
            ->where('type', 'division')
            ->pluck('id', 'name_en');

        $districts = GeographicArea::withoutGlobalScope('user-access')
            ->where('type', 'district')
            ->get(['id', 'name_en', 'parent_id'])
            ->keyBy('name_en');

        $orgsByCode = Organization::withoutGlobalScope('user-access')
            ->whereIn('code', ['ORG-0001', 'ORG-0002', 'ORG-0003', 'ORG-0005'])
            ->pluck('id', 'code');

        $defaultOrgId = Organization::withoutGlobalScope('user-access')->value('id') ?? self::ORGANIZATION_ID;

        $baseCommittees = [
            ['কেন্দ্রীয় ইউনিট', 'Central Unit', 'central', 'Dhaka', 'Dhaka', 'current', '2025-01-01', '2027-12-31', '২০২৫ - ২০২৭', '2025 - 2027'],
            ['ঢাকা বিভাগীয় ইউনিট', 'Dhaka Division Unit', 'division', 'Dhaka', 'Dhaka', 'current', '2025-02-01', '2028-01-31', '২০২৫ - ২০২৮', '2025 - 2028'],
            ['সাভার স্থানীয় ইউনিট', 'Savar Local Unit', 'local', 'Dhaka', 'Dhaka', 'current', '2024-06-01', '2027-05-31', '২০২৪ - ২০২৭', '2024 - 2027'],
            ['ঢাকা জেলা ইউনিট', 'Dhaka District Unit', 'district', 'Dhaka', 'Dhaka', 'current', '2025-01-15', '2027-12-31', '২০২৫ - ২০২৭', '2025 - 2027'],
            ['চট্টগ্রাম বিভাগীয় ইউনিট', 'Chattogram Division Unit', 'division', 'Chattogram', 'Chattogram', 'current', '2025-03-01', '2028-02-28', '২০২৫ - ২০২৮', '2025 - 2028'],
            ['গাজীপুর জেলা ইউনিট', 'Gazipur District Unit', 'district', 'Dhaka', 'Gazipur', 'current', '2025-01-01', '2027-12-31', '২০২৫ - ২০২৭', '2025 - 2027'],
            ['ধামরাই উপজেলা ইউনিট', 'Dhamrai Upazila Unit', 'upazila', 'Dhaka', 'Dhaka', 'current', '2024-07-01', '2027-06-30', '২০২৪ - ২০২৭', '2024 - 2027'],
            ['সাভার উপজেলা ইউনিট', 'Savar Upazila Unit', 'upazila', 'Dhaka', 'Dhaka', 'former', '2021-01-01', '2023-12-31', '২০২১ - ২০২৩', '2021 - 2023'],
            ['রাজশাহী বিভাগীয় ইউনিট', 'Rajshahi Division Unit', 'division', 'Rajshahi', 'Rajshahi', 'current', '2025-01-01', '2027-12-31', '২০২৫ - ২০২৭', '2025 - 2027'],
            ['নারায়ণগঞ্জ জেলা ইউনিট', 'Narayanganj District Unit', 'district', 'Dhaka', 'Narayanganj', 'former', '2020-01-01', '2022-12-31', '২০২০ - ২০২২', '2020 - 2022'],
            ['কেরানীগঞ্জ উপজেলা ইউনিট', 'Keraniganj Upazila Unit', 'upazila', 'Dhaka', 'Dhaka', 'expired', '2022-01-01', '2024-12-31', '২০২২ - ২০২৪', '2022 - 2024'],
            ['খুলনা বিভাগীয় ইউনিট', 'Khulna Division Unit', 'division', 'Khulna', 'Khulna', 'current', '2025-04-01', '2028-03-31', '২০২৫ - ২০২৮', '2025 - 2028'],
            ['মুন্সীগঞ্জ জেলা ইউনিট', 'Munshiganj District Unit', 'district', 'Dhaka', 'Munshiganj', 'former', '2019-01-01', '2021-12-31', '২০১৯ - ২০২১', '2019 - 2021'],
            ['নবাবগঞ্জ উপজেলা ইউনিট', 'Nawabganj Upazila Unit', 'upazila', 'Dhaka', 'Dhaka', 'expired', '2021-06-01', '2024-05-31', '২০২১ - ২০২৪', '2021 - 2024'],
            ['বরিশাল বিভাগীয় ইউনিট', 'Barishal Division Unit', 'division', 'Barishal', 'Barishal', 'current', '2025-01-01', '2027-12-31', '২০২৫ - ২০২৭', '2025 - 2027'],
            ['মানিকগঞ্জ জেলা ইউনিট', 'Manikganj District Unit', 'district', 'Dhaka', 'Manikganj', 'expired', '2020-01-01', '2023-12-31', '২০২০ - ২০২৩', '2020 - 2023'],
            ['দোহার উপজেলা ইউনিট', 'Dohar Upazila Unit', 'upazila', 'Dhaka', 'Dhaka', 'former', '2018-01-01', '2020-12-31', '২০১৮ - ২০২০', '2018 - 2020'],
            ['সিলেট বিভাগীয় ইউনিট', 'Sylhet Division Unit', 'division', 'Sylhet', 'Sylhet', 'current', '2025-05-01', '2028-04-30', '২০২৫ - ২০২৮', '2025 - 2028'],
            ['টাঙ্গাইল জেলা ইউনিট', 'Tangail District Unit', 'district', 'Dhaka', 'Tangail', 'former', '2019-01-01', '2022-12-31', '২০১৯ - ২০২২', '2019 - 2022'],
            ['রংপুর বিভাগীয় ইউনিট', 'Rangpur Division Unit', 'division', 'Rangpur', 'Rangpur', 'current', '2025-01-01', '2027-12-31', '২০২৫ - ২০২৭', '2025 - 2027'],
            ['কিশোরগঞ্জ জেলা ইউনিট', 'Kishoreganj District Unit', 'district', 'Dhaka', 'Kishoreganj', 'expired', '2021-01-01', '2024-12-31', '২০২১ - ২০২৪', '2021 - 2024'],
            ['ময়মনসিংহ বিভাগীয় ইউনিট', 'Mymensingh Division Unit', 'division', 'Mymensingh', 'Mymensingh', 'current', '2025-02-01', '2028-01-31', '২০২৫ - ২০২৮', '2025 - 2028'],
            ['নরসিংদী জেলা ইউনিট', 'Narsingdi District Unit', 'district', 'Dhaka', 'Narsingdi', 'former', '2017-01-01', '2019-12-31', '২০১৭ - ২০১৯', '2017 - 2019'],
            ['ফরিদপুর জেলা ইউনিট', 'Faridpur District Unit', 'district', 'Dhaka', 'Faridpur', 'expired', '2020-01-01', '2023-12-31', '২০২০ - ২০২৩', '2020 - 2023'],
            ['বরগুনা জেলা ইউনিট', 'Barguna District Unit', 'district', 'Barishal', 'Barguna', 'former', '2018-01-01', '2020-12-31', '২০১৮ - ২০২০', '2018 - 2020'],
        ];

        $associateCommittees = [
            ['BTA ঢাকা জেলা কমিটি (২০১৯-২০২১)', 'BTA Dhaka District Committee (2019-2021)', 'district', 'ORG-0002', 'Dhaka', 'Dhaka', 'expired', '2019-01-01', '2021-12-31', '২০১৯ - ২০২১', '2019 - 2021'],
            ['BSTA চট্টগ্রাম জেলা কমিটি (২০১৭-২০১৯)', 'BSTA Chattogram District Committee (2017-2019)', 'district', 'ORG-0001', 'Chattogram', 'Chattogram', 'expired', '2017-01-01', '2019-12-31', '২০১৭ - ২০১৯', '2017 - 2019'],
            ['প্রধান শিক্ষক সমিতি রাজশাহী জেলা কমিটি (২০১৬-২০১৮)', 'BHTA Rajshahi District Committee (2016-2018)', 'district', 'ORG-0003', 'Rajshahi', 'Rajshahi', 'former', '2016-01-01', '2018-12-31', '২০১৬ - ২০১৮', '2016 - 2018'],
            ['কর্মচারী শিক্ষক সমিতি খুলনা জেলা কমিটি (২০২৫-২০২৭)', 'ETA Khulna District Committee (2025-2027)', 'district', 'ORG-0005', 'Khulna', 'Khulna', 'current', '2025-01-01', '2027-12-31', '২০২৫ - ২০২৭', '2025 - 2027'],
        ];

        DB::transaction(function () use ($baseCommittees, $associateCommittees, $divisions, $districts, $orgsByCode, $defaultOrgId): void {
            foreach ($baseCommittees as $index => [$nameBn, $nameEn, $type, $divName, $distName, $status, $startDate, $endDate, $tenureBn, $tenureEn]) {
                $district = $districts->get($distName);
                $divisionId = $divisions->get($divName) ?? ($district?->parent_id);

                $match = [
                    'organization_id' => $defaultOrgId,
                    'name_en' => $nameEn,
                ];

                $existing = Committee::query()->where($match)->first();
                if ($existing) {
                    $updates = [];
                    if ($existing->division_id === null && $divisionId) {
                        $updates['division_id'] = $divisionId;
                    }
                    if ($existing->district_id === null && $district) {
                        $updates['district_id'] = $district->id;
                    }
                    if ($existing->end_date === null) {
                        $updates['start_date'] = $startDate;
                        $updates['end_date'] = $endDate;
                        $updates['tenure_bn'] = $tenureBn;
                        $updates['tenure_en'] = $tenureEn;
                        $updates['committee_status'] = $status;
                    }
                    if ($existing->reference_no === null) {
                        $updates['reference_no'] = sprintf('SKO/COM/%s/%03d', substr($startDate, 0, 4), $index + 1);
                    }
                    if ($updates !== []) {
                        $existing->update($updates);
                    }
                } else {
                    Committee::create([
                        'organization_id' => $defaultOrgId,
                        'committee_type_id' => self::TYPES[$type],
                        'division_id' => $divisionId,
                        'district_id' => $district?->id,
                        'name_bn' => $nameBn,
                        'name_en' => $nameEn,
                        'slug' => Str::slug($nameEn),
                        'tenure_bn' => $tenureBn,
                        'tenure_en' => $tenureEn,
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'committee_status' => $status,
                        'reference_no' => sprintf('SKO/COM/%s/%03d', substr($startDate, 0, 4), $index + 1),
                        'sort_order' => $index + 1,
                        'is_active' => true,
                    ]);
                }
            }

            foreach ($associateCommittees as $offset => [$nameBn, $nameEn, $type, $orgCode, $divName, $distName, $status, $startDate, $endDate, $tenureBn, $tenureEn]) {
                $orgId = $orgsByCode->get($orgCode) ?? $defaultOrgId;
                $district = $districts->get($distName);
                $divisionId = $divisions->get($divName) ?? ($district?->parent_id);

                if (Committee::query()->where('name_en', $nameEn)->exists()) {
                    continue;
                }

                Committee::create([
                    'organization_id' => $orgId,
                    'committee_type_id' => self::TYPES[$type],
                    'division_id' => $divisionId,
                    'district_id' => $district?->id,
                    'name_bn' => $nameBn,
                    'name_en' => $nameEn,
                    'slug' => Str::slug($nameEn),
                    'tenure_bn' => $tenureBn,
                    'tenure_en' => $tenureEn,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'committee_status' => $status,
                    'reference_no' => sprintf('%s/COM/%s/%03d', $orgCode, substr($startDate, 0, 4), $offset + 1),
                    'sort_order' => 26 + $offset,
                    'is_active' => true,
                ]);
            }
        });
    }

    private function seedHero(): void
    {
        if (WebsiteItem::query()->where('type', 'committee-dir')->exists()) {
            return;
        }

        WebsiteItem::create([
            'type' => 'committee-dir',
            'title_bn' => 'অনুমোদিত কমিটির তালিকা',
            'title_en' => 'Approved Committee List',
            'subtitle_bn' => 'অনুমোদিত কমিটিসমূহের তথ্য এখানে প্রদান করা হলো।',
            'subtitle_en' => 'Details of approved central, division, district and upazila committees are presented here.',
            'image_path' => 'assets/frontend/sko/assets/images/hero-banner.jpg',
            'icon' => 'fa-solid fa-users-rectangle',
            'settings' => ['group' => 'hero'],
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }
}
