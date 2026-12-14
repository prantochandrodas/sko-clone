<?php

namespace Tests\Feature;

use App\Models\Designation;
use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\Organization;
use App\Models\Profession;
use Database\Seeders\MembershipTypeSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Tests\TestCase;

class MemberRegistrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function payload(): array
    {
        return [
            'name_bn' => 'ফারহানা আক্তার', 'name_en' => 'Farhana Akter',
            'father_name' => 'আব্দুল করিম', 'mother_name' => 'সালমা বেগম',
            'gender' => 'female', 'birth_date' => '1987-04-15', 'nid' => '9000000001',
            'email' => 'member@example.test', 'password' => 'member-password-123', 'password_confirmation' => 'member-password-123',
            'phone' => '01700000001', 'institution' => 'ঢাকা শিক্ষক প্রশিক্ষণ কলেজ', 'declaration' => '1',
            'photo' => UploadedFile::fake()->createWithContent('portrait.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII=')),
        ];
    }

    public function test_public_form_uses_real_catalogs_and_complete_named_inputs(): void
    {
        $profession = Profession::factory()->create();
        $designation = Designation::factory()->create();
        $active = Organization::factory()->create(['status' => 'active']);
        $inactive = Organization::factory()->create(['status' => 'inactive', 'name_bn' => 'নিষ্ক্রিয় পরীক্ষামূলক শিক্ষক সংগঠন', 'name_en' => 'Inactive Test Teachers Organization']);

        $response = $this->get(route('frontend.registration'))->assertOk()
            ->assertSee('multipart/form-data', false)
            ->assertSee($profession->displayName())->assertSee($designation->displayName())
            ->assertSee($active->displayName())->assertDontSee($inactive->displayName())
            ->assertDontSee('data-design-preview', false);
        foreach (['name_bn', 'name_en', 'blood_group', 'qualification', 'index_number', 'job_status', 'current_organizational_post', 'previous_organizational_post', 'present_village', 'present_post_office', 'permanent_village', 'permanent_post_office', 'permanent_division_id', 'permanent_metropolitan_id', 'nid_softcopy', 'declaration'] as $field) {
            $response->assertSee('name="'.$field.'"', false);
        }
    }

    public function test_guest_registration_persists_complete_member_files_and_multiple_memberships(): void
    {
        Storage::fake('uploads');
        $this->seed(MembershipTypeSeeder::class);
        $division = GeographicArea::factory()->create(['type' => 'division']);
        $district = GeographicArea::factory()->create(['type' => 'district', 'parent_id' => $division->id]);
        $upazila = GeographicArea::factory()->create(['type' => 'upazila', 'parent_id' => $district->id]);
        $metropolitan = GeographicArea::factory()->create(['type' => 'metropolitan', 'parent_id' => $division->id]);
        $profession = Profession::factory()->create();
        $designation = Designation::factory()->create();
        $organizations = Organization::factory()->count(2)->create(['status' => 'active']);
        $payload = [...$this->payload(),
            'index_number' => 'DEMO-1001', 'job_status' => 'working', 'blood_group' => 'O+',
            'qualification' => 'এমএ, বিএড', 'profession_id' => $profession->id, 'designation_id' => $designation->id,
            'workplace' => 'ঢাকা আদর্শ বিদ্যালয়', 'work_experience' => '১০ বছর',
            'current_organizational_post' => 'সদস্য', 'previous_organizational_post' => 'সহকারী সম্পাদক',
            'present_village' => 'মিরপুর', 'present_post_office' => 'মিরপুর',
            'permanent_village' => 'সাভার', 'permanent_post_office' => 'সাভার',
            'address' => 'মিরপুর, ঢাকা', 'permanent_address' => 'সাভার, ঢাকা',
            'email' => 'farhana@example.test', 'whatsapp' => '01800000001',
            'division_id' => $division->id, 'district_id' => $district->id, 'upazila_id' => $upazila->id,
            'permanent_division_id' => $division->id, 'permanent_metropolitan_id' => $metropolitan->id,
            'memberships' => $organizations->map(fn ($organization): array => ['organization_id' => $organization->id, 'member_type' => 'general'])->all(),
            'nid_softcopy' => UploadedFile::fake()->createWithContent('nid.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF"),
            'member_code' => 'FORGED', 'created_by' => 999, 'declaration_accepted_at' => '2000-01-01',
        ];

        $this->withSession(['member_registration_draft' => ['name_bn' => 'Saved draft']])->post(route('frontend.registration.store'), $payload)->assertRedirect(route('frontend.registration'))
            ->assertSessionHasNoErrors()->assertSessionMissing('member_registration_draft')->assertSessionHas('registration_code', 'SKO-M-000001');

        $member = Member::withoutGlobalScopes()->firstOrFail();
        foreach (['index_number', 'job_status', 'current_organizational_post', 'previous_organizational_post', 'present_village', 'present_post_office', 'permanent_village', 'permanent_post_office', 'permanent_division_id', 'permanent_metropolitan_id', 'address', 'permanent_address', 'profession_id', 'designation_id', 'qualification', 'workplace', 'work_experience', 'blood_group', 'whatsapp', 'email'] as $field) {
            $this->assertSame($payload[$field], $member->$field);
        }
        $this->assertSame('SKO-M-000001', $member->member_code);
        $this->assertNull($member->created_by);
        $this->assertTrue($member->declaration_accepted_at->isToday());
        $this->assertCount(2, $member->organizations);
        Storage::disk('uploads')->assertExists(substr($member->photo_path, 8));
        Storage::disk('uploads')->assertExists(substr($member->nid_softcopy_path, 8));
        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
        $this->get(route('frontend.registration'))->assertOk()->assertSee($member->member_code);
    }

    public function test_membership_is_optional_and_bangla_numbers_are_normalized(): void
    {
        Storage::fake('uploads');
        $payload = [...$this->payload(), 'nid' => '৯০০০০০০০০১', 'phone' => '০১৭০০০০০০০১', 'memberships' => [['organization_id' => '', 'member_type' => '']]];

        $this->post(route('frontend.registration.store'), $payload)->assertSessionHasNoErrors();

        $this->assertDatabaseHas('members', ['nid' => '9000000001', 'phone' => '01700000001', 'organization_id' => null]);
        $this->assertDatabaseCount('member_organization', 0);
    }

    #[TestWith(['declaration', '0'])]
    #[TestWith(['phone', '12345'])]
    #[TestWith(['nid', '123'])]
    #[TestWith(['birth_date', '2099-01-01'])]
    #[TestWith(['job_status', 'invalid'])]
    #[TestWith(['name_en', ''])]
    public function test_invalid_registration_is_rejected_without_saving_files(string $field, string $value): void
    {
        Storage::fake('uploads');

        $this->post(route('frontend.registration.store'), [...$this->payload(), $field => $value])->assertSessionHasErrors($field);

        $this->assertDatabaseCount('members', 0);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_same_address_copies_all_current_address_fields_on_the_server(): void
    {
        Storage::fake('uploads');
        $division = GeographicArea::factory()->create(['type' => 'division']);
        $district = GeographicArea::factory()->create(['type' => 'district', 'parent_id' => $division->id]);
        $upazila = GeographicArea::factory()->create(['type' => 'upazila', 'parent_id' => $district->id]);
        $metropolitan = GeographicArea::factory()->create(['type' => 'metropolitan', 'parent_id' => $division->id]);
        $payload = [...$this->payload(), 'same_as_current' => '1', 'present_village' => 'মিরপুর', 'present_post_office' => 'মিরপুর', 'address' => 'মিরপুর, ঢাকা', 'division_id' => $division->id, 'district_id' => $district->id, 'upazila_id' => $upazila->id, 'metropolitan_id' => $metropolitan->id, 'permanent_village' => 'Outdated value', 'permanent_division_id' => 999999];

        $this->post(route('frontend.registration.store'), $payload)->assertSessionHasNoErrors();

        $member = Member::firstOrFail();
        foreach (['present_village' => 'permanent_village', 'present_post_office' => 'permanent_post_office', 'address' => 'permanent_address', 'division_id' => 'permanent_division_id', 'district_id' => 'permanent_district_id', 'upazila_id' => 'permanent_upazila_id', 'metropolitan_id' => 'permanent_metropolitan_id'] as $source => $destination) {
            $this->assertSame($member->$source, $member->$destination);
        }
    }

    public function test_separate_addresses_are_preserved_when_same_address_is_unchecked(): void
    {
        Storage::fake('uploads');

        $this->post(route('frontend.registration.store'), [...$this->payload(), 'same_as_current' => '0', 'present_village' => 'মিরপুর', 'permanent_village' => 'সাভার'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('members', ['present_village' => 'মিরপুর', 'permanent_village' => 'সাভার']);
    }

    public function test_duplicate_nid_is_rejected(): void
    {
        Member::factory()->create(['nid' => '9000000001']);

        $this->post(route('frontend.registration.store'), $this->payload())->assertSessionHasErrors('nid');

        $this->assertDatabaseCount('members', 1);
    }

    public function test_mismatched_present_and_permanent_geography_is_rejected(): void
    {
        $division = GeographicArea::factory()->create(['type' => 'division']);
        $other = GeographicArea::factory()->create(['type' => 'division']);
        $district = GeographicArea::factory()->create(['type' => 'district', 'parent_id' => $other->id]);

        $this->post(route('frontend.registration.store'), [...$this->payload(), 'division_id' => $division->id, 'district_id' => $district->id, 'permanent_division_id' => $division->id, 'permanent_district_id' => $district->id])
            ->assertSessionHasErrors(['district_id', 'permanent_district_id']);

        $this->assertDatabaseCount('members', 0);
    }

    public function test_inactive_organizations_and_unknown_membership_types_are_rejected(): void
    {
        $organization = Organization::factory()->create(['status' => 'inactive']);

        $this->post(route('frontend.registration.store'), [...$this->payload(), 'memberships' => [['organization_id' => $organization->id, 'member_type' => 'unknown']]])
            ->assertSessionHasErrors(['memberships.0.organization_id', 'memberships.0.member_type']);

        $this->assertDatabaseCount('members', 0);
    }

    public function test_invalid_attachment_is_rejected(): void
    {
        Storage::fake('uploads');

        $this->post(route('frontend.registration.store'), [...$this->payload(), 'nid_softcopy' => UploadedFile::fake()->createWithContent('nid.php', '<?php echo "test";')])
            ->assertSessionHasErrors('nid_softcopy');

        $this->assertDatabaseCount('members', 0);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_files_are_removed_if_persistence_fails(): void
    {
        Storage::fake('uploads');
        $dispatcher = Member::getEventDispatcher();
        Member::setEventDispatcher(clone $dispatcher);
        Member::saving(function (Member $member): void {
            throw new RuntimeException('Simulated persistence failure');
        });

        try {
            $this->post(route('frontend.registration.store'), $this->payload())->assertServerError();
        } finally {
            Member::setEventDispatcher($dispatcher);
        }

        $this->assertSame([], Storage::disk('uploads')->allFiles());
        $this->assertDatabaseCount('members', 0);
    }
}
