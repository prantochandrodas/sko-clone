<?php

namespace Tests\Feature;

use App\Helpers\MemberPdf;
use App\Models\Designation;
use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Organization;
use App\Models\Profession;
use App\Models\User;
use Database\Seeders\MembershipTypeSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class MemberManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function admin(): User
    {
        $this->seed([PermissionSeeder::class, MembershipTypeSeeder::class]);
        $user = User::factory()->create(['access_scope' => 'all']);
        $user->assignRole('superadmin');

        return $user;
    }

    public function test_member_creation_persists_fields_files_and_a_unique_immutable_code(): void
    {
        Storage::fake('uploads');
        $admin = $this->admin();
        $profession = Profession::factory()->create(['name_bn' => 'শিক্ষক', 'name_en' => 'Teacher']);
        $designation = Designation::factory()->create(['name_bn' => 'সহকারী শিক্ষক', 'name_en' => 'Assistant Teacher']);
        $division = GeographicArea::factory()->create();
        $district = GeographicArea::factory()->create(['type' => 'district', 'parent_id' => $division->id]);
        $organization = Organization::factory()->create(['status' => 'active']);
        $photo = UploadedFile::fake()->createWithContent('portrait.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='));
        $payload = ['name_bn' => 'ফারহানা আক্তার', 'name_en' => 'Farhana Akter', 'nid' => '1234567890123', 'phone' => '01712345678', 'email' => 'teacher@example.test', 'gender' => 'female', 'birth_date' => '1985-02-10', 'father_name' => 'আব্দুল করিম', 'mother_name' => 'সালমা বেগম', 'blood_group' => 'O+', 'whatsapp' => '01712345678', 'division_id' => $division->id, 'district_id' => $district->id, 'address' => 'ঢাকা', 'permanent_address' => 'বগুড়া', 'qualification' => 'B.Ed.', 'institution' => 'Teacher Training College', 'profession_id' => $profession->id, 'designation_id' => $designation->id, 'workplace' => 'Model School', 'work_experience' => '10 years', 'organization_id' => $organization->id, 'member_type' => 'general', 'photo' => $photo, 'nid_softcopy' => UploadedFile::fake()->createWithContent('nid.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF"), 'member_code' => 'FORGED', 'created_by' => 999];
        $this->actingAs($admin)->post(route('admin.member.store'), $payload)->assertSessionHasNoErrors();
        $member = Member::firstOrFail();
        $this->assertSame('SKO-M-000001', $member->member_code);
        $this->assertNotSame('FORGED', $member->member_code);
        $this->assertSame($admin->id, $member->created_by);
        $this->assertSame('Farhana Akter', $member->name_en);
        $this->assertSame($profession->id, $member->profession_id);
        $this->assertSame($organization->id, $member->organization_id);
        Storage::disk('uploads')->assertExists(substr($member->photo_path, 8));
        Storage::disk('uploads')->assertExists(substr($member->nid_softcopy_path, 8));
        $code = $member->member_code;
        $member->update(['name_en' => 'Farhana Akter Updated']);
        $this->assertSame($code, $member->fresh()->member_code);
        $other = Member::factory()->create();
        $this->assertNotSame($code, $other->member_code);
        $this->get(route('admin.members.show', $member))->assertOk()->assertSee($code)->assertSee('Farhana Akter Updated');
    }

    public function test_minimal_member_is_saved_without_optional_membership_and_invalid_payloads_are_rejected(): void
    {
        $admin = $this->admin();
        $url = route('admin.member.store');
        $this->actingAs($admin)->post($url, ['name_bn' => 'নমুনা শিক্ষক', 'name_en' => 'Sample Teacher'])->assertSessionHasNoErrors();
        $member = Member::firstOrFail();
        $this->assertNull($member->organization_id);
        $this->assertNull($member->member_type);
        $member->update(['nid' => '1234567890123']);
        $this->post($url, ['name_bn' => 'আরেক শিক্ষক', 'name_en' => 'Another Teacher', 'nid' => '1234567890123'])->assertSessionHasErrors('nid');
        $this->post($url, [])->assertSessionHasErrors(['name_bn', 'name_en']);
        $this->post($url, ['name_bn' => 'নমুনা', 'name_en' => 'Sample', 'profession_id' => 99999, 'designation_id' => 99999, 'district_id' => 99999])->assertSessionHasErrors(['profession_id', 'designation_id', 'district_id']);
        $this->post($url, ['name_bn' => 'নমুনা', 'name_en' => 'Sample', 'nid_softcopy' => UploadedFile::fake()->createWithContent('payload.php', '<?php echo 1;')])->assertSessionHasErrors('nid_softcopy');
        $this->assertDatabaseCount('members', 1);
    }

    public function test_filtered_list_print_and_pdf_use_the_same_members(): void
    {
        $admin = $this->admin();
        $profession = Profession::factory()->create();
        $included = Member::factory()->create(['name_en' => 'Matching Teacher', 'profession_id' => $profession->id, 'gender' => 'female']);
        $excluded = Member::factory()->create(['name_en' => 'Other Teacher']);
        $filters = ['search' => 'Matching', 'profession_id' => $profession->id, 'gender' => 'female'];
        $this->actingAs($admin)->get(route('admin.members.index', $filters))->assertOk()->assertViewHas('members', fn ($rows) => $rows->total() === 1 && $rows->first()->is($included));
        $this->get(route('admin.members.print', $filters))->assertOk()->assertSee($included->member_code)->assertDontSee($excluded->member_code)
            ->assertViewHas('filterSummary', fn ($summary) => $summary['Search'] === 'Matching' && isset($summary['Profession'], $summary['Gender']));
        $this->mock(MemberPdf::class, function ($mock) use ($included, $excluded): void {
            $mock->shouldReceive('render')->once()->withArgs(fn (string $html) => str_contains($html, $included->member_code) && ! str_contains($html, $excluded->member_code))->andReturn('%PDF-1.4 sample');
        });
        $this->get(route('admin.members.pdf', $filters))->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertSee('%PDF-1.4');
        $this->get(route('admin.members.show.print', $included))->assertOk()->assertSee($included->member_code);
        $this->get(route('admin.members.show.print', $included))->assertSee(ui('Organization memberships'))->assertSee(ui('Activity history'))->assertSee(ui('Committee & responsibilities'))->assertSee(ui('Professional information'));
        $this->get(route('admin.members.index', ['to_date' => now()->toDateString()]))->assertOk()->assertViewHas('members', fn ($rows) => $rows->total() === 2);
    }

    #[TestWith(['GET', 'members.index', 'members.view'])]
    #[TestWith(['GET', 'members.show', 'members.view'])]
    #[TestWith(['GET', 'members.print', 'members.print'])]
    #[TestWith(['GET', 'members.show.print', 'members.print'])]
    #[TestWith(['GET', 'members.pdf', 'members.pdf'])]
    #[TestWith(['GET', 'members.show.pdf', 'members.pdf'])]
    #[TestWith(['POST', 'member.store', 'persons.create'])]
    public function test_member_actions_require_their_own_permissions(string $method, string $action, string $permission): void
    {
        $this->seed([PermissionSeeder::class, MembershipTypeSeeder::class]);
        $member = Member::factory()->create();
        $url = route('admin.'.$action, str_contains($action, 'show') ? $member : []);
        $this->call($method, $url)->assertRedirect(route('login'));
        $user = User::factory()->create(['access_scope' => 'all']);
        $this->actingAs($user)->call($method, $url)->assertForbidden();
        $user->givePermissionTo($permission);
        $this->mock(MemberPdf::class, fn ($mock) => $mock->shouldReceive('render')->andReturn('%PDF-1.4 fixture'));
        $this->call($method, $url, ['name_bn' => 'নমুনা শিক্ষক', 'name_en' => 'Sample Teacher'])->assertStatus($method === 'POST' ? 302 : 200);
    }

    public function test_selected_access_limits_list_details_print_and_pdf_to_exact_assignments(): void
    {
        $this->seed([PermissionSeeder::class, MembershipTypeSeeder::class]);
        $division = GeographicArea::factory()->create();
        $district = GeographicArea::factory()->create(['type' => 'district', 'parent_id' => $division->id]);
        $visible = Member::factory()->create(['district_id' => $district->id]);
        $hidden = Member::factory()->create(['division_id' => $division->id]);
        $user = User::factory()->create(['access_scope' => 'selected']);
        $user->givePermissionTo(['members.view', 'members.print', 'members.pdf']);
        $user->assignedAreas()->attach($district);
        $this->actingAs($user)->get(route('admin.members.index'))->assertOk()->assertViewHas('members', fn ($rows) => $rows->total() === 1 && $rows->first()->is($visible));
        $this->get(route('admin.members.index', ['view_member' => $hidden->id]))->assertNotFound();
        foreach (['members.show', 'members.show.print', 'members.show.pdf'] as $route) {
            $this->get(route('admin.'.$route, $hidden))->assertNotFound();
        }
    }

    public function test_referenced_catalog_records_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $profession = Profession::factory()->create();
        $designation = Designation::factory()->create();
        $organization = Organization::factory()->create();
        $division = GeographicArea::factory()->create();
        Member::factory()->create(['profession_id' => $profession->id, 'designation_id' => $designation->id, 'organization_id' => $organization->id, 'division_id' => $division->id]);
        foreach (['professions' => $profession, 'designations' => $designation, 'organizations' => $organization] as $resource => $record) {
            $this->actingAs($admin)->delete(route('admin.'.$resource.'.destroy', $record))->assertSessionHasErrors('member');
            $this->assertModelExists($record);
        }
        $this->delete(route('admin.geography.destroy', ['type' => 'division', 'area' => $division]))->assertSessionHasErrors('member');
    }

    public function test_pdf_renderer_produces_a_real_pdf(): void
    {
        if (! is_file(config('members.pdf_binary'))) {
            $this->markTestSkipped('Chrome or Chromium is not installed.');
        }
        $admin = $this->admin();
        $profession = Profession::factory()->create(['name_bn' => 'শিক্ষক', 'name_en' => 'Teacher']);
        $designation = Designation::factory()->create(['name_bn' => 'সহকারী শিক্ষক', 'name_en' => 'Assistant Teacher']);
        $member = Member::factory()->create(['name_bn' => 'ফারহানা আক্তার', 'name_en' => 'Farhana Akter', 'profession_id' => $profession->id, 'designation_id' => $designation->id]);
        $response = $this->actingAs($admin)->get(route('admin.members.show.pdf', $member));
        $response->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $pdf = $response->getContent();
        $this->assertStringStartsWith('%PDF-', $pdf);
        $this->assertGreaterThan(1000, strlen($pdf));
        file_put_contents(storage_path('app/member-profile-qa.pdf'), $pdf);
    }

    public function test_existing_member_codes_are_shortened_without_changing_member_information(): void
    {
        $first = Member::factory()->create(['name_en' => 'First Teacher']);
        $second = Member::factory()->create(['name_en' => 'Second Teacher']);
        DB::table('members')->where('id', $first->id)->update(['member_code' => 'SKO-M-OLD-LONG-CODE-FIRST']);
        DB::table('members')->where('id', $second->id)->update(['member_code' => 'SKO-M-OLD-LONG-CODE-SECOND']);
        $migration = require glob(database_path('migrations/*shorten_member_codes.php'))[0];
        $migration->up();
        $this->assertSame('SKO-M-000001', $first->fresh()->member_code);
        $this->assertSame('SKO-M-000002', $second->fresh()->member_code);
        $this->assertSame('First Teacher', $first->fresh()->name_en);
        $this->assertSame('Second Teacher', $second->fresh()->name_en);
    }

    public function test_member_pagination_keeps_filters_and_respects_valid_page_sizes(): void
    {
        $admin = $this->admin();
        Member::factory()->count(23)->create(['name_en' => 'Sample Teacher']);
        Member::factory()->create(['name_en' => 'Excluded Employee']);
        $response = $this->actingAs($admin)->get(route('admin.members.index', ['search' => 'Sample', 'per_page' => 10, 'page' => 2]));
        $response->assertOk()->assertViewHas('members', fn ($rows) => $rows->total() === 23 && $rows->perPage() === 10 && $rows->currentPage() === 2 && $rows->firstItem() === 11 && $rows->lastItem() === 20)
            ->assertSee('member-filter-grid')->assertSee('app-pagination')->assertSee('search=Sample', false)->assertSee('per_page=10', false)->assertSee('data-pagination-size');
        $this->get(route('admin.members.index', ['search' => 'Sample', 'per_page' => 50]))->assertOk()->assertViewHas('members', fn ($rows) => $rows->count() === 23 && $rows->lastPage() === 1);
        $this->get(route('admin.members.index', ['per_page' => '']))->assertOk()->assertViewHas('members', fn ($rows) => $rows->perPage() === system_per_page());
        $this->from(route('admin.members.index'))->get(route('admin.members.index', ['per_page' => 999]))->assertSessionHasErrors('per_page');
    }

    public function test_member_view_opens_a_profile_modal_and_keeps_list_filters(): void
    {
        $admin = $this->admin();
        $profession = Profession::factory()->create(['name_bn' => 'শিক্ষক', 'name_en' => 'Teacher']);
        $member = Member::factory()->create(['name_en' => 'Modal Teacher', 'profession_id' => $profession->id]);
        $this->actingAs($admin)->get(route('admin.members.index', ['search' => 'Modal', 'per_page' => 10]))
            ->assertOk()->assertSee('aria-haspopup="dialog"', false)->assertDontSee('id="memberViewModal"', false);
        $response = $this->get(route('admin.members.index', ['search' => 'Modal', 'per_page' => 10, 'view_member' => $member->id]));
        $response->assertOk()->assertViewHas('modalMember', fn ($selected) => $selected->is($member))
            ->assertSee('id="memberViewModal"', false)->assertSee('data-auto-open="true"', false)
            ->assertSee('member-profile-grid')->assertSee($member->member_code)->assertSee('Modal Teacher')
            ->assertSee(route('admin.members.show.print', $member))->assertSee(route('admin.members.show.pdf', $member));
        $this->get(route('admin.members.index', ['view_member' => 999999]))->assertNotFound();
        $this->get(route('admin.members.index', ['search' => 'Modal']))->assertViewHas('modalMember', null);
    }

    public function test_pdf_images_are_embedded_only_from_valid_public_images(): void
    {
        $this->assertNull(MemberPdf::imageData(null));
        $this->assertNull(MemberPdf::imageData('../composer.json'));
        $this->assertNull(MemberPdf::imageData('assets/admin/style.css'));
        $path = tempnam(public_path(), 'member-image-test-');
        try {
            file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='));
            $this->assertStringStartsWith('data:image/png;base64,', MemberPdf::imageData(basename($path)));
        } finally {
            unlink($path);
        }
    }

    public function test_member_organization_has_auto_increment_id_and_details_button_opens_dynamic_member_profile(): void
    {
        $admin = $this->admin();
        $organization = Organization::factory()->create(['name_bn' => 'বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি', 'name_en' => 'BSTA', 'status' => 'active']);
        $member = Member::factory()->create([
            'name_bn' => 'ড. আনোয়ার হোসেন',
            'name_en' => 'Dr. Anwar Hossain',
            'father_name' => 'মো. করিম উল্লাহ',
            'qualification' => 'Ph.D. in Education',
            'institution' => 'ঢাকা বিশ্ববিদ্যালয়',
            'workplace' => 'মিরপুর আদর্শ বিদ্যালয়',
            'current_organizational_post' => 'কেন্দ্রীয় আহ্বায়ক',
            'organization_id' => $organization->id,
            'member_type' => 'life',
        ]);

        $application = MembershipApplication::where('member_id', $member->id)->where('organization_id', $organization->id)->firstOrFail();
        $this->assertGreaterThan(0, $application->id);
        $this->assertSame($application->id, $member->organizations()->firstOrFail()->pivot->id);

        DB::table('member_organization')->where('id', $application->id)->update([
            'application_status' => 'approved',
            'starts_at' => '2026-01-01',
            'expires_at' => '2027-12-31',
            'review_note' => 'সকল কাগজপত্র সঠিক আছে',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
            'review_history' => json_encode([[
                'from' => 'pending',
                'status' => 'approved',
                'reviewer_id' => $admin->id,
                'reviewer' => $admin->name,
                'remarks' => 'সকল কাগজপত্র সঠিক আছে',
                'at' => '2026-12-08T10:00:00+00:00',
            ]], JSON_THROW_ON_ERROR),
        ]);

        $profileUrl = route('admin.member.show', $member->id);

        $this->actingAs($admin)->get(route('admin.members.index'))
            ->assertOk()
            ->assertSee($profileUrl, false)
            ->assertSee('বিস্তারিত')
            ->assertDontSee('Person Profile Details')
            ->assertDontSee('Edit Person Profile');

        $this->get($profileUrl)
            ->assertOk()
            ->assertDontSee('Design preview with sample data')
            ->assertSee($member->member_code)
            ->assertSee('ড. আনোয়ার হোসেন')
            ->assertSee('Dr. Anwar Hossain')
            ->assertSee('মো. করিম উল্লাহ')
            ->assertSee('Ph.D. in Education')
            ->assertSee('মিরপুর আদর্শ বিদ্যালয়')
            ->assertSee('কেন্দ্রীয় আহ্বায়ক')
            ->assertSee('বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি')
            ->assertSee('#'.system_number($application->id))
            ->assertSee('সকল কাগজপত্র সঠিক আছে');

        foreach (['personal', 'memberships', 'education', 'committee', 'documents', 'history'] as $tab) {
            $this->get(route('admin.member.show', ['person' => $member->id, 'tab' => $tab]))->assertOk();
        }

        $csv = $this->get(route('admin.member.show', ['person' => $member->id, 'format' => 'csv']));
        $csv->assertOk()->assertDownload($member->member_code.'.csv');
        $this->assertStringContainsString($member->member_code, $csv->streamedContent());
        $this->assertStringContainsString('Dr. Anwar Hossain', $csv->streamedContent());
    }

    public function test_dynamic_member_profile_allows_members_view_and_enforces_access_scope(): void
    {
        $this->seed([PermissionSeeder::class, MembershipTypeSeeder::class]);
        $allowedOrg = Organization::factory()->create(['status' => 'active']);
        $otherOrg = Organization::factory()->create(['status' => 'active']);
        $allowedMember = Member::factory()->create(['organization_id' => $allowedOrg->id]);
        $otherMember = Member::factory()->create(['organization_id' => $otherOrg->id]);

        $user = User::factory()->create(['access_scope' => 'selected']);
        $this->actingAs($user)->get(route('admin.member.show', $allowedMember->id))->assertForbidden();

        $user->givePermissionTo('members.view');
        $user->assignedOrganizations()->attach($allowedOrg->id);

        $this->get(route('admin.member.show', $allowedMember->id))->assertOk()->assertSee($allowedMember->member_code);
        $this->get(route('admin.member.show', $otherMember->id))->assertNotFound();
    }

    public function test_admin_member_create_form_includes_all_registration_fields_and_creates_login_account(): void
    {
        $admin = $this->admin();
        $division = GeographicArea::factory()->create(['type' => 'division']);
        $district = GeographicArea::factory()->create(['type' => 'district', 'parent_id' => $division->id]);
        $upazila = GeographicArea::factory()->create(['type' => 'upazila', 'parent_id' => $district->id]);
        $organization = Organization::factory()->create(['status' => 'active']);

        $createResponse = $this->actingAs($admin)->get(route('admin.member.create'))->assertOk();
        foreach ([
            'email', 'password', 'password_confirmation', 'index_number', 'job_status',
            'current_organizational_post', 'previous_organizational_post',
            'present_village', 'present_post_office', 'same_as_current',
            'permanent_village', 'permanent_post_office',
            'permanent_division_id', 'permanent_district_id', 'permanent_metropolitan_id', 'permanent_upazila_id',
        ] as $field) {
            $createResponse->assertSee('name="'.$field.'"', false);
        }

        $payload = [
            'name_bn' => 'নাজমুল হক',
            'name_en' => 'Nazmul Haque',
            'email' => 'Nazmul.Teacher@Example.Test',
            'password' => 'admin-created-pass',
            'password_confirmation' => 'admin-created-pass',
            'phone' => '০১৭১১১২২৩৩৪',
            'index_number' => '১২৩৪৫',
            'job_status' => 'working',
            'current_organizational_post' => 'জেলা সম্পাদক',
            'previous_organizational_post' => 'উপজেলা সদস্য',
            'present_village' => 'মিরপুর',
            'present_post_office' => 'মিরপুর-১২',
            'division_id' => $division->id,
            'district_id' => $district->id,
            'upazila_id' => $upazila->id,
            'address' => 'মিরপুর, ঢাকা',
            'same_as_current' => '1',
            'memberships' => [['organization_id' => $organization->id, 'member_type' => 'general']],
        ];

        $this->post(route('admin.member.store'), $payload)->assertSessionHasNoErrors();

        $member = Member::firstOrFail();
        $this->assertSame('nazmul.teacher@example.test', $member->email);
        $this->assertSame('01711122334', $member->phone);
        $this->assertSame('12345', $member->index_number);
        $this->assertSame('working', $member->job_status);
        $this->assertSame('জেলা সম্পাদক', $member->current_organizational_post);
        $this->assertSame('উপজেলা সদস্য', $member->previous_organizational_post);
        $this->assertSame('মিরপুর', $member->permanent_village);
        $this->assertSame('মিরপুর-১২', $member->permanent_post_office);
        $this->assertSame($division->id, $member->permanent_division_id);
        $this->assertSame($district->id, $member->permanent_district_id);
        $this->assertSame($upazila->id, $member->permanent_upazila_id);
        $this->assertSame('মিরপুর, ঢাকা', $member->permanent_address);

        $user = $member->user;
        $this->assertNotNull($user);
        $this->assertSame('nazmul.teacher@example.test', $user->email);
        $this->assertSame(strtolower($member->member_code), $user->username);
        $this->assertTrue(Hash::check('admin-created-pass', $user->password));

        $this->put(route('admin.members.update', $member), [
            ...$member->only(Member::FORM_FIELDS),
            'email' => 'nazmul.updated@example.test',
            'password' => 'updated-pass-123',
            'password_confirmation' => 'updated-pass-123',
            'job_status' => 'retired',
            'memberships_present' => 1,
            'memberships' => [['organization_id' => $organization->id, 'member_type' => 'general']],
        ])->assertSessionHasNoErrors();

        $this->assertSame('nazmul.updated@example.test', $user->fresh()->email);
        $this->assertTrue(Hash::check('updated-pass-123', $user->fresh()->password));
        $this->assertSame('retired', $member->fresh()->job_status);

        auth('web')->logout();
        $this->post(route('frontend.login.store'), [
            'login' => 'nazmul.updated@example.test',
            'password' => 'updated-pass-123',
            'login_tab' => 'member',
        ])->assertRedirect(route('frontend.profile'));
        $this->assertAuthenticatedAs($user->fresh(), 'member');
    }

    public function test_admin_member_create_requires_email_and_confirmation_when_password_is_given(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.member.store'), [
            'name_bn' => 'নমুনা শিক্ষক',
            'name_en' => 'Sample Teacher',
            'password' => 'valid-password-123',
            'password_confirmation' => 'valid-password-123',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.member.store'), [
            'name_bn' => 'নমুনা শিক্ষক',
            'name_en' => 'Sample Teacher',
            'email' => 'sample@example.test',
            'password' => 'valid-password-123',
            'password_confirmation' => 'mismatch-password',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseCount('members', 0);
    }
}
