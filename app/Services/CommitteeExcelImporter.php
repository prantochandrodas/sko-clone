<?php

namespace App\Services;

use App\Models\Committee;
use App\Models\CommitteeLevel;
use App\Models\CommitteeType;
use App\Models\GeographicArea;
use App\Models\Organization;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CommitteeExcelImporter
{
    /**
     * Canonical column order used in downloadable sample templates and headerless imports.
     *
     * @var list<string>
     */
    private const array DEFAULT_FIELDS = [
        'organization',
        'committee_type',
        'committee_level',
        'division',
        'district',
        'upazila',
        'metropolitan',
        'name_bn',
        'name_en',
        'slug',
        'start_date',
        'end_date',
        'committee_status',
        'approval_status',
        'approval_no',
        'approval_note',
        'reference_no',
        'description_bn',
        'description_en',
        'office_address',
        'contact_phone',
        'contact_email',
        'contact_website',
        'sort_order',
        'is_active',
    ];

    /**
     * Header aliases (lowercase) mapped to canonical field keys.
     *
     * @var array<string, list<string>>
     */
    private const array HEADER_ALIASES = [
        'organization' => ['organization', 'organization_id', 'org', 'সহযোগী সংগঠন', 'সহযোগী সংগঠন *', 'সংগঠন'],
        'committee_type' => ['committee_type', 'committee_type_id', 'type', 'কমিটির ধরন'],
        'committee_level' => ['committee_level', 'committee_level_id', 'level', 'সাংগঠনিক স্তর', 'স্তর'],
        'division' => ['division', 'division_id', 'বিভাগ'],
        'district' => ['district', 'district_id', 'জেলা'],
        'upazila' => ['upazila', 'upazila_id', 'thana', 'উপজেলা', 'থানা', 'উপজেলা/থানা'],
        'metropolitan' => ['metropolitan', 'metropolitan_id', 'মহানগর'],
        'name_bn' => ['name_bn', 'কমিটির নাম (বাংলা)', 'কমিটির নাম (বাংলা) *', 'কমিটির নাম'],
        'name_en' => ['name_en', 'কমিটির নাম (english)', 'কমিটির নাম (english) *', 'committee name (english)', 'committee name'],
        'slug' => ['slug', 'স্লাগ', 'স্লাগ (slug)'],
        'start_date' => ['start_date', 'কার্যকাল শুরু', 'কার্যকাল (শুরু)', 'কার্যকাল শুরু (yyyy-mm-dd)'],
        'end_date' => ['end_date', 'মেয়াদ শেষ', 'মেয়াদ শেষ', 'মেয়াদ শেষ (yyyy-mm-dd)', 'মেয়াদ শেষ (yyyy-mm-dd)'],
        'committee_status' => ['committee_status', 'status', 'কমিটির অবস্থা', 'অবস্থা'],
        'approval_status' => ['approval_status', 'অনুমোদনের অবস্থা', 'অনুমোদন'],
        'approval_no' => ['approval_no', 'অনুমোদন নং', 'অনুমোদন নম্বর'],
        'approval_note' => ['approval_note', 'অনুমোদন মন্তব্য', 'মন্তব্য'],
        'reference_no' => ['reference_no', 'স্মারক নং', 'স্মারক নম্বর'],
        'description_bn' => ['description_bn', 'বিবরণ (বাংলা)', 'বিবরণ'],
        'description_en' => ['description_en', 'বিবরণ (english)', 'description (english)', 'description'],
        'office_address' => ['office_address', 'address', 'অফিসের ঠিকানা', 'ঠিকানা'],
        'contact_phone' => ['contact_phone', 'phone', 'মোবাইল', 'ফোন', 'মোবাইল / ফোন'],
        'contact_email' => ['contact_email', 'email', 'ইমেইল'],
        'contact_website' => ['contact_website', 'website', 'ওয়েবসাইট', 'ওয়েবসাইট'],
        'sort_order' => ['sort_order', 'sort', 'ক্রম', 'ক্রম (sort order)'],
        'is_active' => ['is_active', 'active', 'সক্রিয়', 'সক্রিয়', 'সক্রিয় (1/0)', 'সক্রিয় (1/0)'],
    ];

    public function __construct(private readonly SimpleXlsxService $spreadsheet) {}

    /** @return array{imported: int, skipped: int, errors: list<string>} */
    public function import(
        string $filePath,
        ?string $originalExtension = null,
        bool $canApprove = false,
        ?int $userId = null,
    ): array {
        $rows = $this->spreadsheet->readRows($filePath, $originalExtension);

        if ($rows === []) {
            return ['imported' => 0, 'skipped' => 0, 'errors' => ['ফাইলে কোনো ডেটা পাওয়া যায়নি।']];
        }

        $orgLookup = $this->buildOrganizationLookup();
        $typeLookup = $this->buildTypeLookup();
        $levelLookup = $this->buildLevelLookup();
        $areaLookups = [
            'division' => $this->buildAreaLookup('division'),
            'district' => $this->buildAreaLookup('district'),
            'upazila' => $this->buildAreaLookup('upazila'),
            'metropolitan' => $this->buildAreaLookup('metropolitan'),
        ];

        $existingKeys = Committee::query()
            ->get(['organization_id', 'committee_level_id', 'name_bn'])
            ->mapWithKeys(fn (Committee $committee): array => [
                $this->uniqueKey((int) $committee->organization_id, $committee->committee_level_id ? (int) $committee->committee_level_id : null, (string) $committee->name_bn) => true,
            ]);

        $existingSlugs = Committee::query()
            ->whereNotNull('slug')
            ->pluck('slug')
            ->mapWithKeys(fn (string $slug): array => [strtolower($slug) => true]);

        $columnMap = $this->detectHeaderMap($rows[0] ?? []);
        $startIndex = $columnMap !== null ? 1 : 0;
        if ($columnMap === null) {
            $columnMap = array_flip(self::DEFAULT_FIELDS);
        }

        $now = now();
        $toInsert = [];
        $skipped = 0;
        $errors = [];

        for ($rowIndex = $startIndex, $total = count($rows); $rowIndex < $total; $rowIndex++) {
            $row = $rows[$rowIndex];
            $excelRow = $rowIndex + 1;

            if ($this->isRowEmpty($row)) {
                continue;
            }

            $val = fn (string $field): string => isset($columnMap[$field]) ? trim((string) ($row[$columnMap[$field]] ?? '')) : '';

            $orgRaw = $val('organization');
            $org = $orgLookup[mb_strtolower($orgRaw)] ?? null;
            if (! $org) {
                $skipped++;
                $this->pushError($errors, "সারি {$excelRow}: সহযোগী সংগঠন পাওয়া যায়নি ({$orgRaw})।");

                continue;
            }

            $nameBn = $val('name_bn');
            $nameEn = $val('name_en');
            if ($nameBn === '' || $nameEn === '') {
                $skipped++;
                $this->pushError($errors, "সারি {$excelRow}: কমিটির নাম (বাংলা) এবং কমিটির নাম (English) উভয়ই আবশ্যক।");

                continue;
            }

            $typeId = null;
            $typeRaw = $val('committee_type');
            if ($typeRaw !== '') {
                $type = $typeLookup[mb_strtolower($typeRaw)] ?? null;
                if (! $type) {
                    $skipped++;
                    $this->pushError($errors, "সারি {$excelRow}: কমিটির ধরন পাওয়া যায়নি ({$typeRaw})।");

                    continue;
                }
                $typeId = $type->id;
            }

            $levelId = null;
            $levelRaw = $val('committee_level');
            if ($levelRaw !== '') {
                $level = $levelLookup[mb_strtolower($levelRaw)] ?? null;
                if (! $level) {
                    $skipped++;
                    $this->pushError($errors, "সারি {$excelRow}: সাংগঠনিক স্তর পাওয়া যায়নি ({$levelRaw})।");

                    continue;
                }
                $levelId = $level->id;
            }

            $areaIds = [];
            $areaError = false;
            foreach (['division', 'district', 'upazila', 'metropolitan'] as $areaType) {
                $areaRaw = $val($areaType);
                if ($areaRaw === '') {
                    $areaIds[$areaType] = null;

                    continue;
                }

                $area = $areaLookups[$areaType][mb_strtolower($areaRaw)] ?? null;
                if (! $area) {
                    $skipped++;
                    $this->pushError($errors, "সারি {$excelRow}: {$areaType} পাওয়া যায়নি ({$areaRaw})।");
                    $areaError = true;
                    break;
                }
                $areaIds[$areaType] = $area->id;
            }
            if ($areaError) {
                continue;
            }

            $startDateRaw = $val('start_date');
            $startDate = $this->parseDate($startDateRaw);
            if ($startDateRaw !== '' && $startDate === null) {
                $skipped++;
                $this->pushError($errors, "সারি {$excelRow}: কার্যকাল শুরুর তারিখ সঠিক নয় ({$startDateRaw})।");

                continue;
            }

            $endDateRaw = $val('end_date');
            $endDate = $this->parseDate($endDateRaw);
            if ($endDateRaw !== '' && $endDate === null) {
                $skipped++;
                $this->pushError($errors, "সারি {$excelRow}: মেয়াদ শেষের তারিখ সঠিক নয় ({$endDateRaw})।");

                continue;
            }

            if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
                $skipped++;
                $this->pushError($errors, "সারি {$excelRow}: মেয়াদ শেষের তারিখ শুরুর তারিখের আগে হতে পারবে না।");

                continue;
            }

            $emailRaw = $val('contact_email');
            if ($emailRaw !== '' && filter_var($emailRaw, FILTER_VALIDATE_EMAIL) === false) {
                $skipped++;
                $this->pushError($errors, "সারি {$excelRow}: ইমেইল সঠিক নয় ({$emailRaw})।");

                continue;
            }

            $key = $this->uniqueKey((int) $org->id, $levelId, $nameBn);
            if ($existingKeys->has($key)) {
                $skipped++;

                continue;
            }

            $slugRaw = $val('slug');
            $slug = null;
            if ($slugRaw !== '') {
                $slug = Str::slug($slugRaw);
                if ($slug !== '' && $existingSlugs->has(strtolower($slug))) {
                    $skipped++;
                    $this->pushError($errors, "সারি {$excelRow}: স্লাগ ইতিমধ্যেই ব্যবহৃত হয়েছে ({$slug})।");

                    continue;
                }
                if ($slug !== '') {
                    $existingSlugs->put(strtolower($slug), true);
                } else {
                    $slug = null;
                }
            }

            $tenureEn = null;
            $tenureBn = null;
            if ($startDate !== null || $endDate !== null) {
                $startYear = $startDate ? substr($startDate, 0, 4) : '';
                $endYear = $endDate ? substr($endDate, 0, 4) : '';
                $tenureEn = $startYear !== '' && $endYear !== ''
                    ? $startYear.' - '.$endYear
                    : ($startYear ?: $endYear);
                $tenureBn = strtr($tenureEn, [
                    '0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
                    '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯',
                ]);
            }

            $committeeStatus = $this->parseCommitteeStatus($val('committee_status'));
            if ($committeeStatus === 'current' && $endDate !== null && $endDate < today()->toDateString()) {
                $committeeStatus = 'expired';
            }

            $approvalStatus = $this->parseApprovalStatus($val('approval_status'));
            if ($approvalStatus === 'approved' && ! $canApprove) {
                $approvalStatus = 'pending';
            }

            $isActiveRaw = $val('is_active');
            $isActive = $isActiveRaw !== ''
                ? $this->parseBoolean($isActiveRaw)
                : ($approvalStatus === 'approved');
            if ($approvalStatus !== 'approved') {
                $isActive = false;
            }

            $sortOrderRaw = $val('sort_order');
            $sortOrder = ($sortOrderRaw !== '' && is_numeric($sortOrderRaw)) ? max(0, (int) $sortOrderRaw) : 0;

            $existingKeys->put($key, true);

            $toInsert[] = [
                'organization_id' => $org->id,
                'committee_type_id' => $typeId,
                'committee_level_id' => $levelId,
                'division_id' => $areaIds['division'],
                'district_id' => $areaIds['district'],
                'upazila_id' => $areaIds['upazila'],
                'metropolitan_id' => $areaIds['metropolitan'],
                'name_bn' => $nameBn,
                'name_en' => $nameEn,
                'slug' => $slug,
                'tenure_bn' => $tenureBn,
                'tenure_en' => $tenureEn,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'committee_status' => $committeeStatus,
                'approval_status' => $approvalStatus,
                'approval_no' => $this->nullable($val('approval_no')),
                'approved_by' => $approvalStatus === 'approved' ? $userId : null,
                'approved_at' => $approvalStatus === 'approved' ? $now : null,
                'approval_note' => $this->nullable($val('approval_note')),
                'reference_no' => $this->nullable($val('reference_no')),
                'description_bn' => $this->nullable($val('description_bn')),
                'description_en' => $this->nullable($val('description_en')),
                'office_address' => $this->nullable($val('office_address')),
                'contact_phone' => $this->nullable($val('contact_phone')),
                'contact_email' => $this->nullable($emailRaw),
                'contact_website' => $this->nullable($val('contact_website')),
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($toInsert !== []) {
            DB::transaction(function () use ($toInsert): void {
                foreach (array_chunk($toInsert, 200) as $chunk) {
                    DB::table('committees')->insert($chunk);
                }
            });
        }

        return [
            'imported' => count($toInsert),
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }

    /** @return list<list<string>> */
    public function sampleRows(): array
    {
        return [
            [
                'সহযোগী সংগঠন *',
                'কমিটির ধরন',
                'সাংগঠনিক স্তর',
                'বিভাগ',
                'জেলা',
                'উপজেলা/থানা',
                'মহানগর',
                'কমিটির নাম (বাংলা) *',
                'কমিটির নাম (English) *',
                'স্লাগ (Slug)',
                'কার্যকাল শুরু (YYYY-MM-DD)',
                'মেয়াদ শেষ (YYYY-MM-DD)',
                'কমিটির অবস্থা',
                'অনুমোদনের অবস্থা',
                'অনুমোদন নং',
                'অনুমোদন মন্তব্য',
                'স্মারক নং',
                'বিবরণ (বাংলা)',
                'বিবরণ (English)',
                'অফিসের ঠিকানা',
                'মোবাইল / ফোন',
                'ইমেইল',
                'ওয়েবসাইট',
                'ক্রম (Sort Order)',
                'সক্রিয় (1/0)',
            ],
            [
                'BSTA',
                '',
                'কেন্দ্রীয়',
                '',
                '',
                '',
                '',
                'কেন্দ্রীয় কমিটি',
                'Central Committee',
                '',
                '',
                '',
                'current',
                'pending',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '0',
                '0',
            ],
            [
                'BSTA',
                'নির্বাহী কমিটি',
                'জেলা',
                'ঢাকা',
                'ঢাকা',
                '',
                '',
                'ঢাকা জেলা কমিটি',
                'Dhaka District Committee',
                'bsta-dhaka-district-committee',
                '2026-07-01',
                '2028-06-30',
                'current',
                'pending',
                '',
                '',
                'BSTA/DHK/2026/01',
                'বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি ঢাকা জেলা কমিটি।',
                'Bangladesh Secondary Teachers Association Dhaka District Committee.',
                '১২/এ, মিরপুর রোড, ঢাকা',
                '01711-000001',
                'dhaka@example.edu.bd',
                'https://example.edu.bd',
                '1',
                '0',
            ],
            [
                'BTA',
                '',
                'উপজেলা/থানা',
                'ঢাকা',
                'ঢাকা',
                'সাভার',
                '',
                'সাভার উপজেলা/থানা কমিটি',
                'Savar Upazila/Thana Committee',
                '',
                '',
                '',
                'current',
                'pending',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '2',
                '0',
            ],
        ];
    }

    /**
     * @param  list<string>  $headerRow
     * @return array<string, int>|null
     */
    private function detectHeaderMap(array $headerRow): ?array
    {
        $map = [];

        foreach ($headerRow as $index => $cell) {
            $normalized = mb_strtolower(trim($cell));
            if ($normalized === '') {
                continue;
            }

            foreach (self::HEADER_ALIASES as $field => $aliases) {
                if (in_array($normalized, $aliases, true) && ! array_key_exists($field, $map)) {
                    $map[$field] = $index;
                    break;
                }
            }
        }

        return count($map) >= 2 ? $map : null;
    }

    /** @param list<string> $row */
    private function isRowEmpty(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim($cell) !== '') {
                return false;
            }
        }

        return true;
    }

    /** @return array<string, Organization> */
    private function buildOrganizationLookup(): array
    {
        $map = [];
        foreach (Organization::query()->get(['id', 'code', 'acronym', 'slug', 'name_bn', 'name_en']) as $org) {
            foreach ([(string) $org->id, $org->code, $org->acronym, $org->slug, $org->name_bn, $org->name_en] as $candidate) {
                $key = mb_strtolower(trim((string) $candidate));
                if ($key !== '') {
                    $map[$key] = $org;
                }
            }
        }

        return $map;
    }

    /** @return array<string, CommitteeType> */
    private function buildTypeLookup(): array
    {
        $map = [];
        foreach (CommitteeType::query()->get(['id', 'name_bn', 'name_en']) as $type) {
            foreach ([(string) $type->id, $type->name_bn, $type->name_en] as $candidate) {
                $key = mb_strtolower(trim((string) $candidate));
                if ($key !== '') {
                    $map[$key] = $type;
                }
            }
        }

        return $map;
    }

    /** @return array<string, CommitteeLevel> */
    private function buildLevelLookup(): array
    {
        $map = [];
        foreach (CommitteeLevel::query()->get(['id', 'code', 'name_bn', 'name_en']) as $level) {
            foreach ([(string) $level->id, $level->code, $level->name_bn, $level->name_en] as $candidate) {
                $key = mb_strtolower(trim((string) $candidate));
                if ($key !== '') {
                    $map[$key] = $level;
                }
            }
        }

        return $map;
    }

    /** @return array<string, GeographicArea> */
    private function buildAreaLookup(string $type): array
    {
        $map = [];
        foreach (GeographicArea::withoutGlobalScope('user-access')->where('type', $type)->get(['id', 'code', 'name_bn', 'name_en']) as $area) {
            foreach ([(string) $area->id, $area->code, $area->name_bn, $area->name_en] as $candidate) {
                $key = mb_strtolower(trim((string) $candidate));
                if ($key !== '') {
                    $map[$key] = $area;
                }
            }
        }

        return $map;
    }

    private function parseDate(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }

        // Convert Excel serial date number (1900 epoch).
        if (is_numeric($value) && (float) $value > 20000 && (float) $value < 80000) {
            try {
                return Carbon::create(1899, 12, 30)->addDays((int) floor((float) $value))->toDateString();
            } catch (\Throwable) {
                return null;
            }
        }

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'm/d/Y'] as $format) {
            try {
                $parsed = Carbon::createFromFormat($format, $value);
                if ($parsed !== false && $parsed->format($format) === $value) {
                    return $parsed->toDateString();
                }
            } catch (\Throwable) {
                continue;
            }
        }

        return null;
    }

    private function parseCommitteeStatus(string $value): string
    {
        return match (mb_strtolower(trim($value))) {
            'former', 'সাবেক' => 'former',
            'expired', 'মেয়াদোত্তীর্ণ', 'মেয়াদোত্তীর্ণ' => 'expired',
            default => 'current',
        };
    }

    private function parseApprovalStatus(string $value): string
    {
        return match (mb_strtolower(trim($value))) {
            'approved', 'অনুমোদিত' => 'approved',
            'rejected', 'প্রত্যাখ্যাত' => 'rejected',
            default => 'pending',
        };
    }

    private function parseBoolean(string $value): bool
    {
        return in_array(mb_strtolower(trim($value)), ['1', 'yes', 'true', 'active', 'হ্যাঁ', 'সক্রিয়', 'সক্রিয়'], true);
    }

    private function nullable(string $value): ?string
    {
        $value = trim($value);

        return $value !== '' ? $value : null;
    }

    private function uniqueKey(int $organizationId, ?int $levelId, string $nameBn): string
    {
        return $organizationId.'|'.($levelId ?? 'null').'|'.trim($nameBn);
    }

    /** @param list<string> $errors */
    private function pushError(array &$errors, string $message): void
    {
        if (count($errors) < 20) {
            $errors[] = $message;
        }
    }
}
