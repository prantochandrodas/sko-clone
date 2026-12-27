<?php

namespace Tests\Feature;

use App\Models\Committee;
use App\Models\CommitteeLevel;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\CommitteeLevelSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CommitteeBulkApprovalTest extends TestCase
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

    private function makeCommittee(Organization $org, CommitteeLevel $level, string $nameBn, string $nameEn): Committee
    {
        return Committee::create([
            'organization_id' => $org->id,
            'committee_type_id' => null,
            'committee_level_id' => $level->id,
            'name_bn' => $nameBn,
            'name_en' => $nameEn,
            'committee_status' => 'current',
            'approval_status' => 'pending',
            'is_active' => false,
            'sort_order' => 0,
        ]);
    }

    public function test_unit_management_sidebar_menus_are_hidden(): void
    {
        $this->seedBase();
        $user = $this->userWithPermissions(['dashboard.view', 'geography-division.view', 'units.view']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee(route('admin.units.index'), false)
            ->assertDontSee(route('admin.units.hierarchy'), false);
    }

    public function test_create_committee_page_hides_initial_members_section(): void
    {
        $this->seedBase();
        $user = $this->userWithPermissions(['committees.view', 'committees.create']);

        $this->actingAs($user)
            ->get(route('admin.committees.create'))
            ->assertOk()
            ->assertDontSee('প্রাথমিক সদস্য তালিকা (Members)')
            ->assertDontSee('id="cmCreateAddMemberModal"', false)
            ->assertSee('যোগাযোগের তথ্য (Contact Info)');
    }

    public function test_approver_can_bulk_approve_reject_and_reset_multiple_committees(): void
    {
        $this->seedBase();
        $approver = $this->userWithPermissions(['committees.view', 'committees.approve']);
        $bsta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BSTA')->firstOrFail();
        $level = CommitteeLevel::where('code', 'district')->firstOrFail();

        $c1 = $this->makeCommittee($bsta, $level, 'ঢাকা জেলা কমিটি', 'Dhaka District Committee');
        $c2 = $this->makeCommittee($bsta, $level, 'কুমিল্লা জেলা কমিটি', 'Cumilla District Committee');
        $c3 = $this->makeCommittee($bsta, $level, 'সিলেট জেলা কমিটি', 'Sylhet District Committee');

        $this->actingAs($approver)
            ->get(route('admin.committees.approvals'))
            ->assertOk()
            ->assertSee('id="cm-approval-select-all"', false)
            ->assertSee('id="cm-bulk-approval-bar"', false)
            ->assertSee(route('admin.committees.approval.bulk-decide'), false);

        // Bulk approve c1 and c2; c3 stays pending
        $this->actingAs($approver)
            ->post(route('admin.committees.approval.bulk-decide'), [
                'committee_ids' => [$c1->id, $c2->id],
                'decision' => 'approve',
                'approval_note' => 'একসাথে অনুমোদিত।',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $c1->refresh();
        $c2->refresh();
        $c3->refresh();

        $this->assertSame('approved', $c1->approval_status);
        $this->assertTrue($c1->is_active);
        $this->assertNotNull($c1->approval_no);
        $this->assertSame($approver->id, $c1->approved_by);
        $this->assertSame('একসাথে অনুমোদিত।', $c1->approval_note);

        $this->assertSame('approved', $c2->approval_status);
        $this->assertTrue($c2->is_active);
        $this->assertNotNull($c2->approval_no);

        $this->assertSame('pending', $c3->approval_status);
        $this->assertFalse($c3->is_active);

        // Bulk reject c2 and c3
        $this->actingAs($approver)
            ->post(route('admin.committees.approval.bulk-decide'), [
                'committee_ids' => [$c2->id, $c3->id],
                'decision' => 'reject',
                'approval_note' => 'তথ্য অসম্পূর্ণ।',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $c2->refresh();
        $c3->refresh();
        $this->assertSame('rejected', $c2->approval_status);
        $this->assertFalse($c2->is_active);
        $this->assertSame('rejected', $c3->approval_status);
        $this->assertFalse($c3->is_active);

        // Bulk reset to pending
        $this->actingAs($approver)
            ->post(route('admin.committees.approval.bulk-decide'), [
                'committee_ids' => [$c1->id, $c2->id],
                'decision' => 'pending',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $c1->refresh();
        $c2->refresh();
        $this->assertSame('pending', $c1->approval_status);
        $this->assertNull($c1->approved_by);
        $this->assertFalse($c1->is_active);
        $this->assertSame('pending', $c2->approval_status);
    }

    public function test_user_without_approve_permission_cannot_bulk_decide(): void
    {
        $this->seedBase();
        $viewer = $this->userWithPermissions(['committees.view']);
        $bsta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BSTA')->firstOrFail();
        $level = CommitteeLevel::where('code', 'central')->firstOrFail();
        $committee = $this->makeCommittee($bsta, $level, 'কেন্দ্রীয় কমিটি', 'Central Committee');

        $this->actingAs($viewer)
            ->get(route('admin.committees.approvals'))
            ->assertOk()
            ->assertDontSee('id="cm-bulk-approval-bar"', false);

        $this->actingAs($viewer)
            ->post(route('admin.committees.approval.bulk-decide'), [
                'committee_ids' => [$committee->id],
                'decision' => 'approve',
            ])
            ->assertForbidden();

        $this->assertSame('pending', $committee->fresh()->approval_status);
    }
}
