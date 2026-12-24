<?php

namespace Tests\Feature;

use App\Models\Committee;
use App\Models\CommitteeLevel;
use App\Models\CommitteeType;
use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\User;
use App\Services\SimpleXlsxService;
use Database\Seeders\BangladeshGeographySeeder;
use Database\Seeders\CommitteeLevelSeeder;
use Database\Seeders\CommitteeTypeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CommitteeExcelImportTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function seedBase(): void
    {
        $this->seed([
            OrganizationSeeder::class,
            CommitteeLevelSeeder::class,
            TranslationSeeder::class,
        ]);
    }

    private function userWithPermissions(array $permissions): User
    {
        $user = User::factory()->create();
        foreach ($permissions as $permission) {
            $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        }

        return $user;
    }

    public function test_user_can_download_xlsx_and_csv_import_templates(): void
    {
        $this->seedBase();
        $user = $this->userWithPermissions(['committees.view', 'committees.create']);

        $xlsxResponse = $this->actingAs($user)
            ->get(route('admin.committees.import-template', 'xlsx'))
            ->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $xlsxResponse->headers->get('Content-Type')
        );
        $this->assertStringStartsWith("PK\x03\x04", $xlsxResponse->getContent());

        $csvResponse = $this->actingAs($user)
            ->get(route('admin.committees.import-template', 'csv'))
            ->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('Content-Type'));
    }

    public function test_user_can_import_committees_from_xlsx_file_with_null_optional_fields(): void
    {
        $this->seedBase();
        $user = $this->userWithPermissions(['committees.view', 'committees.create']);
        $bsta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BSTA')->firstOrFail();
        $bta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BTA')->firstOrFail();
        $centralLevel = CommitteeLevel::where('code', 'central')->firstOrFail();
        $districtLevel = CommitteeLevel::where('code', 'district')->firstOrFail();
        $upazilaLevel = CommitteeLevel::where('code', 'upazila')->firstOrFail();

        $xlsxBytes = (new SimpleXlsxService)->buildXlsx([
            ['সহযোগী সংগঠন', 'সাংগঠনিক স্তর', 'কমিটির নাম (বাংলা)', 'কমিটির নাম (English)'],
            ['BSTA', 'কেন্দ্রীয়', 'কেন্দ্রীয় কমিটি', 'Central Committee'],
            [$bsta->code, 'district', 'ঢাকা জেলা কমিটি', 'Dhaka District Committee'],
            [$bta->name_bn, 'উপজেলা/থানা', 'সাভার উপজেলা/থানা কমিটি', 'Savar Upazila/Thana Committee'],
            // Duplicate row inside same file should be skipped
            ['BSTA', 'central', 'কেন্দ্রীয় কমিটি', 'Central Committee'],
            // Invalid org row should be reported as error
            ['UNKNOWN-ORG', 'district', 'ভুল কমিটি', 'Invalid Committee'],
        ]);

        $file = UploadedFile::fake()->createWithContent('committees.xlsx', $xlsxBytes);

        $this->actingAs($user)
            ->post(route('admin.committees.import'), ['import_file' => $file])
            ->assertRedirect(route('admin.committees.index'))
            ->assertSessionHas('success')
            ->assertSessionHas('import_errors');

        $this->assertSame(3, Committee::query()->count());

        $central = Committee::query()
            ->where('organization_id', $bsta->id)
            ->where('committee_level_id', $centralLevel->id)
            ->firstOrFail();
        $this->assertSame('কেন্দ্রীয় কমিটি', $central->name_bn);
        $this->assertSame('Central Committee', $central->name_en);
        $this->assertSame('pending', $central->approval_status);
        $this->assertFalse($central->is_active);
        $this->assertNull($central->committee_type_id);
        $this->assertNull($central->slug);
        $this->assertNull($central->start_date);
        $this->assertNull($central->end_date);
        $this->assertNull($central->reference_no);

        $this->assertDatabaseHas('committees', [
            'organization_id' => $bsta->id,
            'committee_level_id' => $districtLevel->id,
            'name_bn' => 'ঢাকা জেলা কমিটি',
        ]);
        $this->assertDatabaseHas('committees', [
            'organization_id' => $bta->id,
            'committee_level_id' => $upazilaLevel->id,
            'name_bn' => 'সাভার উপজেলা/থানা কমিটি',
        ]);
    }

    public function test_user_can_import_committees_from_csv_file_and_skips_duplicates(): void
    {
        $this->seedBase();
        $user = $this->userWithPermissions(['committees.view', 'committees.create']);
        $bta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BTA')->firstOrFail();
        $districtLevel = CommitteeLevel::where('code', 'district')->firstOrFail();

        $csv = "\xEF\xBB\xBF"
            ."organization,level,name_bn,name_en\n"
            ."BTA,district,চট্টগ্রাম জেলা কমিটি,Chattogram District Committee\n";

        $file = UploadedFile::fake()->createWithContent('committees.csv', $csv);

        $this->actingAs($user)
            ->post(route('admin.committees.import'), ['import_file' => $file])
            ->assertRedirect(route('admin.committees.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('committees', [
            'organization_id' => $bta->id,
            'committee_level_id' => $districtLevel->id,
            'name_bn' => 'চট্টগ্রাম জেলা কমিটি',
            'name_en' => 'Chattogram District Committee',
            'committee_type_id' => null,
            'approval_status' => 'pending',
            'is_active' => 0,
        ]);

        // Re-importing same CSV skips duplicate
        $fileAgain = UploadedFile::fake()->createWithContent('committees.csv', $csv);
        $this->actingAs($user)
            ->post(route('admin.committees.import'), ['import_file' => $fileAgain])
            ->assertRedirect(route('admin.committees.index'))
            ->assertSessionHas('warning');

        $this->assertSame(1, Committee::query()->count());
    }

    public function test_unauthorized_user_cannot_import_committees(): void
    {
        $this->seedBase();
        $user = $this->userWithPermissions(['committees.view']);
        $file = UploadedFile::fake()->createWithContent('committees.csv', "organization,level,name_bn,name_en\n");

        $this->actingAs($user)
            ->get(route('admin.committees.import-template', 'xlsx'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('admin.committees.import'), ['import_file' => $file])
            ->assertForbidden();
    }

    public function test_user_can_import_all_committee_fields_and_optional_blank_fields_stay_null(): void
    {
        $this->seed([
            OrganizationSeeder::class,
            BangladeshGeographySeeder::class,
            CommitteeTypeSeeder::class,
            CommitteeLevelSeeder::class,
            TranslationSeeder::class,
        ]);

        $approver = $this->userWithPermissions(['committees.view', 'committees.create', 'committees.approve']);
        $nonApprover = $this->userWithPermissions(['committees.view', 'committees.create']);

        $bsta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BSTA')->firstOrFail();
        $executiveType = CommitteeType::where('name_en', 'Executive Committee')->firstOrFail();
        $districtLevel = CommitteeLevel::where('code', 'district')->firstOrFail();
        $dhakaDivision = GeographicArea::withoutGlobalScope('user-access')->where('type', 'division')->where('name_en', 'Dhaka')->firstOrFail();
        $dhakaDistrict = GeographicArea::withoutGlobalScope('user-access')->where('type', 'district')->where('name_en', 'Dhaka')->firstOrFail();

        $headers = [
            'সহযোগী সংগঠন *', 'কমিটির ধরন', 'সাংগঠনিক স্তর', 'বিভাগ', 'জেলা', 'উপজেলা/থানা', 'মহানগর',
            'কমিটির নাম (বাংলা) *', 'কমিটির নাম (English) *', 'স্লাগ (Slug)',
            'কার্যকাল শুরু (YYYY-MM-DD)', 'মেয়াদ শেষ (YYYY-MM-DD)', 'কমিটির অবস্থা',
            'অনুমোদনের অবস্থা', 'অনুমোদন নং', 'অনুমোদন মন্তব্য', 'স্মারক নং',
            'বিবরণ (বাংলা)', 'বিবরণ (English)', 'অফিসের ঠিকানা', 'মোবাইল / ফোন',
            'ইমেইল', 'ওয়েবসাইট', 'ক্রম (Sort Order)', 'সক্রিয় (1/0)',
        ];

        $xlsxBytes = (new SimpleXlsxService)->buildXlsx([
            $headers,
            [
                'BSTA', 'নির্বাহী কমিটি', 'জেলা', 'ঢাকা', 'ঢাকা', '', '',
                'ঢাকা জেলা পূর্ণ কমিটি', 'Dhaka District Full Committee', 'bsta-dhaka-full-2026',
                '2026-07-01', '2028-06-30', 'current',
                'approved', 'BSTA/APR/2026/10', 'পূর্ণ যাচাইকৃত', 'BSTA/REF/2026/10',
                'বিস্তারিত বাংলা বিবরণ', 'Detailed English description', '১২/এ, মিরপুর রোড, ঢাকা', '01711-223344',
                'dhaka@example.edu.bd', 'https://example.edu.bd', '7', '1',
            ],
        ]);

        // Non-approver cannot self-approve via Excel
        $this->actingAs($nonApprover)
            ->post(route('admin.committees.import'), [
                'import_file' => UploadedFile::fake()->createWithContent('full-non-approver.xlsx', $xlsxBytes),
            ])
            ->assertRedirect(route('admin.committees.index'))
            ->assertSessionHas('success');

        $committee = Committee::where('slug', 'bsta-dhaka-full-2026')->firstOrFail();
        $this->assertSame($bsta->id, $committee->organization_id);
        $this->assertSame($executiveType->id, $committee->committee_type_id);
        $this->assertSame($districtLevel->id, $committee->committee_level_id);
        $this->assertSame($dhakaDivision->id, $committee->division_id);
        $this->assertSame($dhakaDistrict->id, $committee->district_id);
        $this->assertNull($committee->upazila_id);
        $this->assertNull($committee->metropolitan_id);
        $this->assertSame('2026-07-01', $committee->start_date->toDateString());
        $this->assertSame('2028-06-30', $committee->end_date->toDateString());
        $this->assertSame('2026 - 2028', $committee->tenure_en);
        $this->assertSame('২০২৬ - ২০২৮', $committee->tenure_bn);
        $this->assertSame('pending', $committee->approval_status);
        $this->assertFalse($committee->is_active);
        $this->assertSame('BSTA/REF/2026/10', $committee->reference_no);
        $this->assertSame('dhaka@example.edu.bd', $committee->contact_email);
        $this->assertSame(7, $committee->sort_order);

        // Approver can import an approved active committee
        $approvedBytes = (new SimpleXlsxService)->buildXlsx([
            $headers,
            [
                'BSTA', '', 'কেন্দ্রীয়', '', '', '', '',
                'কেন্দ্রীয় অনুমোদিত কমিটি', 'Central Approved Committee', '',
                '2025-01-01', '2026-01-01', 'current',
                'approved', 'BSTA/APR/2026/99', 'অনুমোদিত', '',
                '', '', '', '', '', '', '', '1',
            ],
        ]);

        $this->actingAs($approver)
            ->post(route('admin.committees.import'), [
                'import_file' => UploadedFile::fake()->createWithContent('full-approver.xlsx', $approvedBytes),
            ])
            ->assertRedirect(route('admin.committees.index'))
            ->assertSessionHas('success');

        $approved = Committee::where('name_bn', 'কেন্দ্রীয় অনুমোদিত কমিটি')->firstOrFail();
        $this->assertSame('approved', $approved->approval_status);
        $this->assertSame($approver->id, $approved->approved_by);
        $this->assertTrue($approved->is_active);
        // Past end_date automatically resolves status to expired
        $this->assertSame('expired', $approved->committee_status);
        $this->assertNull($approved->committee_type_id);
        $this->assertNull($approved->slug);
    }
}
