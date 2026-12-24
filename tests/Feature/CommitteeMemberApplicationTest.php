<?php

namespace Tests\Feature;

use App\Models\Committee;
use App\Models\CommitteeDesignation;
use App\Models\CommitteeLevel;
use App\Models\CommitteeMember;
use App\Models\CommitteeMemberApplication;
use App\Models\Member;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\CommitteeDesignationSeeder;
use Database\Seeders\CommitteeLevelSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CommitteeMemberApplicationTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function seedBase(): void
    {
        $this->seed([
            OrganizationSeeder::class,
            CommitteeLevelSeeder::class,
            CommitteeDesignationSeeder::class,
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

    public function test_committee_level_membership_charge_can_be_updated_and_displayed(): void
    {
        $this->seedBase();
        $admin = $this->userWithPermissions([
            'committee-levels.view',
            'committee-levels.create',
            'committee-levels.edit',
        ]);

        $upazila = CommitteeLevel::where('code', 'upazila')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.committee-levels.update', $upazila), [
                'name_bn' => $upazila->name_bn,
                'name_en' => $upazila->name_en,
                'code' => $upazila->code,
                'badge_color' => $upazila->badge_color,
                'membership_charge' => 1000,
                'sort_order' => $upazila->sort_order,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.committee-levels.index'));

        $this->assertSame('1000.00', (string) $upazila->fresh()->membership_charge);

        $this->withSession(['locale' => 'en'])
            ->actingAs($admin)
            ->get(route('admin.committee-levels.index'))
            ->assertOk()
            ->assertSee('1,000.00');
    }

    public function test_members_page_links_to_application_flow_instead_of_direct_modal(): void
    {
        $this->seedBase();
        $user = $this->userWithPermissions(['committees.view', 'committees.edit']);

        $this->actingAs($user)
            ->get(route('admin.committees.members.index'))
            ->assertOk()
            ->assertSee(route('admin.committees.member-applications.create'), false)
            ->assertDontSee('id="cmQuickAddMemberModal"', false);
    }

    public function test_ten_member_thana_application_calculates_10000_unpaid_and_adds_members_only_on_approval(): void
    {
        $this->seedBase();
        $applicant = $this->userWithPermissions(['committees.view', 'committees.edit']);
        $approver = $this->userWithPermissions(['committees.view', 'committees.approve']);

        $bsta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BSTA')->firstOrFail();
        $upazila = CommitteeLevel::where('code', 'upazila')->firstOrFail();
        $upazila->update(['membership_charge' => 1000]);

        $designation = CommitteeDesignation::query()->firstOrFail();

        $committee = Committee::create([
            'organization_id' => $bsta->id,
            'committee_type_id' => null,
            'committee_level_id' => $upazila->id,
            'name_bn' => 'সাভার উপজেলা/থানা কমিটি',
            'name_en' => 'Savar Upazila/Thana Committee',
            'committee_status' => 'current',
            'approval_status' => 'approved',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $members = Member::factory()->count(10)->create(['organization_id' => $bsta->id]);
        $memberPayload = $members->map(fn (Member $m): array => [
            'member_id' => $m->id,
            'committee_designation_id' => $designation->id,
            'is_executive' => '1',
            'is_top_leader' => '0',
        ])->all();

        // Duplicate member in same application must fail
        $duplicatePayload = $memberPayload;
        $duplicatePayload[1]['member_id'] = $duplicatePayload[0]['member_id'];
        $this->actingAs($applicant)
            ->post(route('admin.committees.member-applications.store'), [
                'committee_id' => $committee->id,
                'members' => $duplicatePayload,
            ])
            ->assertSessionHasErrors('members.0.member_id');

        // Submit valid 10-member application
        $this->actingAs($applicant)
            ->post(route('admin.committees.member-applications.store'), [
                'committee_id' => $committee->id,
                'note' => 'সাভার থানা কমিটির ১০ জন নতুন সদস্যের আবেদন।',
                'members' => $memberPayload,
            ])
            ->assertRedirect();

        $application = CommitteeMemberApplication::query()->firstOrFail();
        $this->assertNotNull($application->application_no);
        $this->assertSame($committee->id, $application->committee_id);
        $this->assertSame($upazila->id, $application->committee_level_id);
        $this->assertSame('1000.00', (string) $application->unit_charge);
        $this->assertSame(10, $application->member_count);
        $this->assertSame('10000.00', (string) $application->total_charge);
        $this->assertSame('unpaid', $application->payment_status);
        $this->assertSame('pending', $application->approval_status);
        $this->assertSame(10, $application->items()->count());

        // Members must NOT be in committee_members before approval
        $this->assertSame(0, CommitteeMember::query()->where('committee_id', $committee->id)->count());

        // Changing level charge later must NOT alter existing application snapshot
        $upazila->update(['membership_charge' => 2500]);
        $this->assertSame('10000.00', (string) $application->fresh()->total_charge);

        // User without committees.approve cannot approve
        $this->actingAs($applicant)
            ->post(route('admin.committees.member-applications.decide', $application), [
                'decision' => 'approve',
            ])
            ->assertForbidden();

        // Approver approves -> all 10 members are inserted into committee_members
        $this->actingAs($approver)
            ->post(route('admin.committees.member-applications.decide', $application), [
                'decision' => 'approve',
                'approval_note' => 'অনুমোদিত।',
            ])
            ->assertRedirect(route('admin.committees.member-applications.show', $application));

        $application->refresh();
        $this->assertSame('approved', $application->approval_status);
        $this->assertSame($approver->id, $application->approved_by);
        $this->assertSame('unpaid', $application->payment_status);
        $this->assertSame(10, CommitteeMember::query()->where('committee_id', $committee->id)->count());

        // Trying to re-apply for an already-added member fails
        $this->actingAs($applicant)
            ->post(route('admin.committees.member-applications.store'), [
                'committee_id' => $committee->id,
                'members' => [$memberPayload[0]],
            ])
            ->assertSessionHasErrors('members');
    }

    public function test_rejected_application_does_not_add_members(): void
    {
        $this->seedBase();
        $applicant = $this->userWithPermissions(['committees.view', 'committees.edit']);
        $approver = $this->userWithPermissions(['committees.view', 'committees.approve']);

        $bsta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BSTA')->firstOrFail();
        $district = CommitteeLevel::where('code', 'district')->firstOrFail();
        $district->update(['membership_charge' => 2000]);
        $designation = CommitteeDesignation::query()->firstOrFail();

        $committee = Committee::create([
            'organization_id' => $bsta->id,
            'committee_type_id' => null,
            'committee_level_id' => $district->id,
            'name_bn' => 'ঢাকা জেলা কমিটি',
            'name_en' => 'Dhaka District Committee',
            'committee_status' => 'current',
            'approval_status' => 'approved',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $member = Member::factory()->create(['organization_id' => $bsta->id]);

        $this->actingAs($applicant)
            ->post(route('admin.committees.member-applications.store'), [
                'committee_id' => $committee->id,
                'members' => [
                    [
                        'member_id' => $member->id,
                        'committee_designation_id' => $designation->id,
                    ],
                ],
            ])
            ->assertRedirect();

        $application = CommitteeMemberApplication::query()->firstOrFail();
        $this->assertSame('2000.00', (string) $application->total_charge);

        $this->actingAs($approver)
            ->post(route('admin.committees.member-applications.decide', $application), [
                'decision' => 'reject',
                'approval_note' => 'তথ্য অসম্পূর্ণ।',
            ])
            ->assertRedirect();

        $this->assertSame('rejected', $application->fresh()->approval_status);
        $this->assertSame(0, CommitteeMember::query()->where('committee_id', $committee->id)->count());
    }
}
