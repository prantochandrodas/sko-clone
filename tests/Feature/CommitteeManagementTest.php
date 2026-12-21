<?php

namespace Tests\Feature;

use App\Models\Committee;
use App\Models\CommitteeDesignation;
use App\Models\CommitteeLevel;
use App\Models\CommitteeType;
use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\BangladeshGeographySeeder;
use Database\Seeders\CommitteeDesignationSeeder;
use Database\Seeders\CommitteeDetailsSeeder;
use Database\Seeders\CommitteeLevelSeeder;
use Database\Seeders\CommitteeSeeder;
use Database\Seeders\CommitteeTypeSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CommitteeManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();

        foreach (['committees', 'committee-types', 'committee-levels', 'committee-designations'] as $module) {
            foreach (['view', 'create', 'edit', 'delete'] as $action) {
                $user->givePermissionTo(Permission::findOrCreate($module.'.'.$action, 'web'));
            }
        }
        $user->givePermissionTo(Permission::findOrCreate('committees.approve', 'web'));

        return $user;
    }

    private function seedDomain(): void
    {
        $this->seed([
            OrganizationSeeder::class,
            BangladeshGeographySeeder::class,
            CommitteeTypeSeeder::class,
            CommitteeLevelSeeder::class,
            CommitteeDesignationSeeder::class,
            CommitteeSeeder::class,
            CommitteeDetailsSeeder::class,
            TranslationSeeder::class,
        ]);
    }

    public function test_unwanted_history_and_bulk_routes_are_not_registered(): void
    {
        $this->assertFalse(Route::has('admin.committees.history'));
        $this->assertTrue(Route::has('admin.committees.approvals'));
        $this->assertTrue(Route::has('admin.committees.approval.decide'));
        $this->assertFalse(Route::has('admin.committees.bulk-action'));
        $this->assertFalse(Route::has('admin.committees.duplicate'));
    }

    public function test_committee_level_and_designation_crud_works(): void
    {
        $this->seedDomain();
        $admin = $this->admin();

        // Level CRUD
        $this->actingAs($admin)->get(route('admin.committee-levels.index'))->assertOk()->assertSee('কেন্দ্রীয়');

        $this->actingAs($admin)->post(route('admin.committee-levels.store'), [
            'name_bn' => 'ইউনিয়ন স্তর',
            'name_en' => 'Union Level',
            'code' => 'union',
            'badge_color' => 'level-upazila',
            'sort_order' => 10,
            'is_active' => 1,
        ])->assertRedirect(route('admin.committee-levels.index'));

        $level = CommitteeLevel::where('code', 'union')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.committee-levels.update', $level), [
            'name_bn' => 'ইউনিয়ন ও ওয়ার্ড স্তর',
            'name_en' => 'Union & Ward Level',
            'code' => 'union_ward',
            'badge_color' => 'level-upazila',
            'sort_order' => 11,
            'is_active' => 1,
        ])->assertRedirect(route('admin.committee-levels.index'));

        $this->assertSame('union_ward', $level->fresh()->code);

        $this->actingAs($admin)->delete(route('admin.committee-levels.destroy', $level))
            ->assertRedirect(route('admin.committee-levels.index'));
        $this->assertDatabaseMissing('committee_levels', ['id' => $level->id]);

        // Designation CRUD
        $this->actingAs($admin)->get(route('admin.committee-designations.index'))->assertOk()->assertSee('সভাপতি');

        $this->actingAs($admin)->post(route('admin.committee-designations.store'), [
            'name_bn' => 'আইন সম্পাদক',
            'name_en' => 'Legal Secretary',
            'category' => 'executive',
            'badge_color' => 'bg-purple',
            'sort_order' => 15,
            'is_active' => 1,
        ])->assertRedirect(route('admin.committee-designations.index'));

        $designation = CommitteeDesignation::where('name_bn', 'আইন সম্পাদক')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.committee-designations.update', $designation), [
            'name_bn' => 'আইন ও অধিকার সম্পাদক',
            'name_en' => 'Legal & Rights Secretary',
            'category' => 'executive',
            'badge_color' => 'bg-green',
            'sort_order' => 16,
            'is_active' => 1,
        ])->assertRedirect(route('admin.committee-designations.index'));

        $this->assertSame('bg-green', $designation->fresh()->badge_color);

        $this->actingAs($admin)->delete(route('admin.committee-designations.destroy', $designation))
            ->assertRedirect(route('admin.committee-designations.index'));
        $this->assertDatabaseMissing('committee_designations', ['id' => $designation->id]);
    }

    public function test_admin_committee_screens_and_exports_render_cleanly(): void
    {
        $this->seedDomain();
        $admin = $this->admin();
        $committee = Committee::query()->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.committees.index', ['per_page' => 10]))
            ->assertOk()
            ->assertSee('Committee Management – কমিটি ব্যবস্থাপনা')
            ->assertSee('বর্তমান কমিটি')
            ->assertSee('সাবেক কমিটি')
            ->assertSee('মেয়াদোত্তীর্ণ কমিটি')
            ->assertSee('class="app-pagination"', false)
            ->assertDontSee('Committee History');

        $this->actingAs($admin)
            ->get(route('admin.committees.create'))
            ->assertOk()
            ->assertSee('সাংগঠনিক স্তর')
            ->assertSee('প্রাথমিক সদস্য তালিকা')
            ->assertDontSee('name="tenure_bn"', false)
            ->assertDontSee('name="tenure_en"', false);

        $this->actingAs($admin)
            ->get(route('admin.committees.show', $committee))
            ->assertOk()
            ->assertSee('শীর্ষ নেতৃত্ব')
            ->assertSee('পূর্ণাঙ্গ সদস্য তালিকা')
            ->assertDontSee('ইতিহাস (History)');

        $this->actingAs($admin)
            ->get(route('admin.committees.edit', $committee))
            ->assertOk()
            ->assertSee('Edit Committee – কমিটির তথ্য সংশোধন')
            ->assertDontSee('অনুমোদনের অবস্থা')
            ->assertDontSee('name="tenure_bn"', false)
            ->assertDontSee('name="tenure_en"', false);

        $this->actingAs($admin)
            ->get(route('admin.committees.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->actingAs($admin)
            ->get(route('admin.committees.print'))
            ->assertOk()
            ->assertSee('কমিটির তালিকা');

        $this->actingAs($admin)
            ->get(route('admin.committees.show.print', $committee))
            ->assertOk()
            ->assertSee($committee->name_bn);
    }

    public function test_committee_create_members_documents_reflect_on_all_four_frontend_pages(): void
    {
        Storage::fake('uploads');
        $this->seedDomain();
        $admin = $this->admin();

        $bsta = Organization::withoutGlobalScope('user-access')
            ->where('slug', 'bangladesh-secondary-teachers-association')
            ->firstOrFail();
        $type = CommitteeType::where('name_en', 'District committee')->firstOrFail();
        $level = CommitteeLevel::where('code', 'district')->firstOrFail();
        $beforeDistrictLevelCount = Committee::query()
            ->where('organization_id', $bsta->id)
            ->where('committee_level_id', $level->id)
            ->where('is_active', true)
            ->approved()
            ->count();
        $president = CommitteeDesignation::where('name_bn', 'সভাপতি')->firstOrFail();
        $division = GeographicArea::withoutGlobalScope('user-access')->where('type', 'division')->where('name_en', 'Dhaka')->firstOrFail();
        $district = GeographicArea::withoutGlobalScope('user-access')->where('type', 'district')->where('name_en', 'Dhaka')->firstOrFail();

        $member = Member::factory()->create([
            'name_bn' => 'অধ্যাপক ড. সাইফুল ইসলাম',
            'name_en' => 'Prof. Dr. Saiful Islam',
            'institution' => 'চাঁদপুর সরকারি কলেজ, চাঁদপুর',
            'phone' => '01755-667788',
            'email' => 'saiful@example.edu.bd',
            'organization_id' => $bsta->id,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.committees.store'), [
            'organization_id' => $bsta->id,
            'committee_type_id' => $type->id,
            'committee_level_id' => $level->id,
            'division_id' => $division->id,
            'district_id' => $district->id,
            'name_bn' => 'BSTA ঢাকা বিশেষ কমিটি ২০২৬',
            'name_en' => 'BSTA Dhaka Special Committee 2026',
            'start_date' => '2026-07-01',
            'end_date' => '2028-06-30',
            'committee_status' => 'current',
            'reference_no' => 'BSTA/DHK/2026/99',
            'office_address' => '১২/এ, মিরপুর রোড, ঢাকা-১২০৭',
            'contact_phone' => '+880 1799-112233',
            'contact_email' => 'dhaka-bsta@example.edu.bd',
            'contact_website' => 'https://dhaka-bsta.example.edu.bd',
            'sort_order' => 1,
            'is_active' => 1,
            'members' => [
                [
                    'member_id' => $member->id,
                    'committee_designation_id' => $president->id,
                    'is_executive' => '1',
                    'is_top_leader' => '1',
                ],
            ],
            'document_types' => [0 => 'approval_letter'],
            'document_titles' => [0 => 'কমিটির অনুমোদনপত্র ২০২৬'],
            'documents' => [0 => UploadedFile::fake()->create('approval-2026.pdf', 100, 'application/pdf')],
        ]);

        $committee = Committee::where('name_en', 'BSTA Dhaka Special Committee 2026')->firstOrFail();
        $response->assertRedirect(route('admin.committees.index'));
        $this->assertSame('pending', $committee->approval_status);
        $this->assertFalse($committee->is_active);

        $doc = $committee->documents()->firstOrFail();

        // Pending committee must NOT appear on any frontend page or allow document download
        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.committee-directory', ['organization' => $bsta->slug]))
            ->assertOk()
            ->assertDontSee('BSTA ঢাকা বিশেষ কমিটি ২০২৬');
        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.committee-details', $committee))
            ->assertNotFound();
        $this->get(route('frontend.committee-documents.download', [$committee, $doc]))
            ->assertNotFound();

        // User without committees.approve cannot approve
        $editorOnly = User::factory()->create();
        $editorOnly->givePermissionTo(Permission::findOrCreate('committees.view', 'web'));
        $editorOnly->givePermissionTo(Permission::findOrCreate('committees.edit', 'web'));
        $this->actingAs($editorOnly)
            ->post(route('admin.committees.approval.decide', $committee), ['decision' => 'approve'])
            ->assertForbidden();

        // Approver can view approval queue and approve the committee
        $this->actingAs($admin)
            ->get(route('admin.committees.approvals', ['approval_status' => 'pending']))
            ->assertOk()
            ->assertSee('BSTA ঢাকা বিশেষ কমিটি ২০২৬');

        $this->actingAs($admin)
            ->post(route('admin.committees.approval.decide', $committee), [
                'decision' => 'approve',
                'approval_note' => 'সকল নথি যাচাই করে অনুমোদিত।',
            ])
            ->assertRedirect();

        $committee->refresh();
        $this->assertSame('approved', $committee->approval_status);
        $this->assertNotNull($committee->approval_no);
        $this->assertSame($admin->id, $committee->approved_by);
        $this->assertTrue($committee->is_active);

        // 1. org-details/{slug} — shows committee stats grouped by organizational level (সাংগঠনিক স্তর)
        $orgDetailsResponse = $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.org-details', ['organization' => $bsta->slug]))
            ->assertOk()
            ->assertSee('BSTA ঢাকা বিশেষ কমিটি ২০২৬')
            ->assertViewHas('committeeLevels', function ($levels) use ($level, $beforeDistrictLevelCount): bool {
                $districtLevel = $levels->firstWhere('id', $level->id);

                return $districtLevel !== null && (int) $districtLevel->committees_count === $beforeDistrictLevelCount + 1;
            });

        $orgDetailsResponse->assertSee($level->name_bn);
        preg_match('/<div class="org-stats-bar mb-4">.*?<\/div>\s*<nav class="org-nav-tabs/s', $orgDetailsResponse->getContent(), $statsBarMatch);
        $this->assertNotEmpty($statsBarMatch);
        $this->assertStringContainsString($level->name_bn, $statsBarMatch[0]);
        $this->assertStringNotContainsString($type->name_bn, $statsBarMatch[0]);

        // 2. committee-details/{id}
        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.committee-details', $committee))
            ->assertOk()
            ->assertSee('অধ্যাপক ড. সাইফুল ইসলাম')
            ->assertSee('চাঁদপুর সরকারি কলেজ, চাঁদপুর')
            ->assertSee('01755-667788')
            ->assertSee('কমিটির অনুমোদনপত্র ২০২৬')
            ->assertSee('১২/এ, মিরপুর রোড, ঢাকা-১২০৭')
            ->assertSee('+880 1799-112233')
            ->assertSee('dhaka-bsta@example.edu.bd')
            ->assertDontSee('অধ্যক্ষ মো: সেলিম ভূইয়া');

        // Public document download
        $this->get(route('frontend.committee-documents.download', [$committee, $doc]))->assertOk();

        // 3. committee-directory?organization={slug}
        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.committee-directory', ['organization' => $bsta->slug]))
            ->assertOk()
            ->assertSee('BSTA ঢাকা বিশেষ কমিটি ২০২৬');

        // 4. former-committees?organization={slug}
        $committee->update(['committee_status' => 'former']);
        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.former-committees', ['organization' => $bsta->slug]))
            ->assertOk()
            ->assertSee('BSTA ঢাকা বিশেষ কমিটি ২০২৬');

        // Rejected committee is hidden from former-committees too
        $this->actingAs($admin)
            ->post(route('admin.committees.approval.decide', $committee), [
                'decision' => 'reject',
                'approval_note' => 'নথিপত্র অসম্পূর্ণ।',
            ])
            ->assertRedirect();
        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.former-committees', ['organization' => $bsta->slug]))
            ->assertOk()
            ->assertDontSee('BSTA ঢাকা বিশেষ কমিটি ২০২৬');
    }

    public function test_unauthorized_user_cannot_access_new_committee_cruds(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.committee-levels.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.committee-designations.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.committees.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.committees.members.index'))->assertForbidden();
    }

    public function test_committee_members_require_registered_member_id_and_have_no_duplicate_columns(): void
    {
        $this->seedDomain();
        $admin = $this->admin();

        $this->assertFalse(Schema::hasColumn('committees', 'total_members_limit'));
        $this->assertFalse(Schema::hasColumn('committees', 'executive_members_limit'));

        foreach (['name_bn', 'name_en', 'member_code', 'workplace', 'phone', 'email', 'photo_path'] as $removedColumn) {
            $this->assertFalse(
                Schema::hasColumn('committee_members', $removedColumn),
                "Column {$removedColumn} should be dropped from committee_members."
            );
        }

        $bsta = Organization::withoutGlobalScope('user-access')
            ->where('slug', 'bangladesh-secondary-teachers-association')
            ->firstOrFail();
        $type = CommitteeType::where('name_en', 'District committee')->firstOrFail();
        $level = CommitteeLevel::where('code', 'district')->firstOrFail();
        $designation = CommitteeDesignation::where('name_bn', 'সাধারণ সম্পাদক')->firstOrFail();

        $firstMember = Member::factory()->create([
            'name_bn' => 'মো. তানভীর আহমেদ',
            'name_en' => 'Md. Tanvir Ahmed',
            'institution' => 'ভাওয়াল বদরে আলম সরকারি কলেজ, গাজীপুর',
            'phone' => '01722-334455',
            'email' => 'tanvir@example.edu.bd',
            'organization_id' => $bsta->id,
        ]);
        $secondMember = Member::factory()->create([
            'name_bn' => 'ড. নুসরাত জাহান',
            'name_en' => 'Dr. Nusrat Jahan',
            'institution' => 'টঙ্গী সরকারি কলেজ, গাজীপুর',
            'phone' => '01811-556677',
            'email' => 'nusrat@example.edu.bd',
            'organization_id' => $bsta->id,
        ]);

        // Create committee using modal-submitted member_id
        $this->actingAs($admin)->post(route('admin.committees.store'), [
            'organization_id' => $bsta->id,
            'committee_type_id' => $type->id,
            'committee_level_id' => $level->id,
            'name_bn' => 'BSTA গাজীপুর নতুন কমিটি ২০২৬',
            'name_en' => 'BSTA Gazipur New Committee 2026',
            'committee_status' => 'current',
            'sort_order' => 1,
            'is_active' => 1,
            'members' => [
                [
                    'member_id' => $firstMember->id,
                    'committee_designation_id' => $designation->id,
                    'is_executive' => '1',
                    'is_top_leader' => '1',
                ],
            ],
        ])->assertRedirect(route('admin.committees.index'));

        $committee = Committee::where('name_en', 'BSTA Gazipur New Committee 2026')->firstOrFail();
        $created = $committee->committeeMembers()->where('member_id', $firstMember->id)->firstOrFail();
        $this->assertTrue($created->is_executive);
        $this->assertTrue($created->is_top_leader);
        $this->assertSame('01722-334455', $created->phone);
        $this->assertSame('ভাওয়াল বদরে আলম সরকারি কলেজ, গাজীপুর', $created->displayWorkplace());

        // Missing member_id must fail validation
        $this->actingAs($admin)
            ->post(route('admin.committees.members.quick-store'), [
                'committee_id' => $committee->id,
                'committee_designation_id' => $designation->id,
            ])
            ->assertSessionHasErrors('member_id');

        // Duplicate member_id on same committee must fail validation
        $this->actingAs($admin)
            ->post(route('admin.committees.members.quick-store'), [
                'committee_id' => $committee->id,
                'member_id' => $firstMember->id,
                'committee_designation_id' => $designation->id,
            ])
            ->assertSessionHasErrors('member_id');

        // Adding another registered member succeeds
        $this->actingAs($admin)
            ->post(route('admin.committees.members.quick-store'), [
                'committee_id' => $committee->id,
                'member_id' => $secondMember->id,
                'committee_designation_id' => $designation->id,
                'is_executive' => 1,
                'is_top_leader' => 0,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('committee_members', [
            'committee_id' => $committee->id,
            'member_id' => $secondMember->id,
        ]);

        // Verify All Committee Members page searches through members table
        $this->actingAs($admin)
            ->get(route('admin.committees.members.index', ['per_page' => 10, 'search' => 'নুসরাত']))
            ->assertOk()
            ->assertSee('ড. নুসরাত জাহান')
            ->assertSee('টঙ্গী সরকারি কলেজ, গাজীপুর')
            ->assertDontSee('মো. তানভীর আহমেদ')
            ->assertSee('class="app-pagination"', false);
    }

    public function test_committee_with_past_end_date_is_treated_as_expired(): void
    {
        $this->seedDomain();
        $admin = $this->admin();

        $bta = Organization::withoutGlobalScope('user-access')
            ->where('acronym', 'BTA')
            ->firstOrFail();
        $type = CommitteeType::where('name_en', 'District committee')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.committees.store'), [
            'organization_id' => $bta->id,
            'committee_type_id' => $type->id,
            'name_bn' => 'BTA কুমিল্লা জেলা প্রস্তাবিত কমিটি',
            'name_en' => 'BTA Cumilla District Proposed Committee',
            'start_date' => '2025-01-01',
            'end_date' => '2026-01-01',
            'committee_status' => 'current',
            'reference_no' => 'COM-BTA-CUM-TEST',
            'sort_order' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.committees.index'));

        $committee = Committee::where('reference_no', 'COM-BTA-CUM-TEST')->firstOrFail();
        $this->assertSame('expired', $committee->committee_status);
        $this->assertSame('expired', $committee->effectiveStatus());

        // Simulate a legacy row whose DB column still says 'current' even though end_date is in the past
        $committee->update(['committee_status' => 'current']);
        $committee->refresh();
        $this->assertSame('expired', $committee->effectiveStatus());

        $this->withSession(['locale' => 'bn'])
            ->actingAs($admin)
            ->get(route('admin.committees.index', ['committee_status' => 'expired']))
            ->assertOk()
            ->assertSee('BTA কুমিল্লা জেলা প্রস্তাবিত কমিটি')
            ->assertSee('মেয়াদোত্তীর্ণ');

        $this->withSession(['locale' => 'bn'])
            ->actingAs($admin)
            ->get(route('admin.committees.index', ['committee_status' => 'current']))
            ->assertOk()
            ->assertDontSee('BTA কুমিল্লা জেলা প্রস্তাবিত কমিটি');

        // Explicitly marked 'former' stays 'former' even when end_date is in the past
        $committee->update(['committee_status' => 'former']);
        $this->assertSame('former', $committee->fresh()->effectiveStatus());
    }
}
