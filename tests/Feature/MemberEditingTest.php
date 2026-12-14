<?php

namespace Tests\Feature;

use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\MembershipTypeSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MemberEditingTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function admin(): User
    {
        $this->seed([PermissionSeeder::class, MembershipTypeSeeder::class]);
        $admin = User::factory()->create(['access_scope' => 'all']);
        $admin->assignRole('superadmin');

        return $admin;
    }

    public function test_create_and_edit_persist_multiple_organizations_with_independent_membership_types(): void
    {
        $admin = $this->admin();
        $first = Organization::factory()->create(['status' => 'active']);
        $second = Organization::factory()->create(['status' => 'active']);
        $payload = ['name_bn' => 'ফারহানা আক্তার', 'name_en' => 'Farhana Akter', 'nid' => '1234567890123', 'memberships_present' => 1, 'memberships' => [
            ['organization_id' => $first->id, 'member_type' => 'life'],
            ['organization_id' => $second->id, 'member_type' => 'employee'],
        ]];
        $this->actingAs($admin)->post(route('admin.member.store'), $payload)->assertSessionHasNoErrors();
        $member = Member::firstOrFail();
        $code = $member->member_code;
        $this->assertDatabaseHas('member_organization', ['member_id' => $member->id, 'organization_id' => $first->id, 'member_type' => 'life']);
        $this->assertDatabaseHas('member_organization', ['member_id' => $member->id, 'organization_id' => $second->id, 'member_type' => 'employee']);
        $this->get(route('admin.members.index'))->assertSee(route('admin.members.edit', $member));
        $response = $this->get(route('admin.members.edit', $member));
        $response->assertOk()->assertSee('Farhana Akter')->assertSee('data-add-membership')->assertSee('memberships[1][organization_id]', false)->assertSee(route('admin.members.update', $member));
        $this->assertSame(1, substr_count($response->getContent(), 'assets/admin/member-form.js'));
        $payload['name_en'] = 'Farhana Akter Updated';
        $payload['memberships'] = [['organization_id' => $second->id, 'member_type' => 'associate']];
        $this->put(route('admin.members.update', $member), $payload)->assertSessionHasNoErrors();
        $this->assertSame($code, $member->fresh()->member_code);
        $this->assertSame('Farhana Akter Updated', $member->fresh()->name_en);
        $this->assertSame($admin->id, $member->fresh()->created_by);
        $this->assertSame($second->id, $member->fresh()->organization_id);
        $this->assertDatabaseMissing('member_organization', ['member_id' => $member->id, 'organization_id' => $first->id]);
        $this->assertDatabaseHas('member_organization', ['member_id' => $member->id, 'organization_id' => $second->id, 'member_type' => 'associate']);
        $this->get(route('admin.members.show', $member))->assertSee($second->name_bn);
        $this->put(route('admin.members.update', $member), ['name_bn' => $member->name_bn, 'name_en' => $member->name_en, 'memberships_present' => 1])->assertSessionHasNoErrors();
        $this->assertSame(0, $member->organizations()->count());
        $this->assertNull($member->fresh()->organization_id);
    }

    public function test_duplicate_incomplete_and_unauthorized_memberships_are_rejected(): void
    {
        $this->seed([PermissionSeeder::class, MembershipTypeSeeder::class]);
        $allowed = Organization::factory()->create(['status' => 'active']);
        $forbidden = Organization::factory()->create(['status' => 'active']);
        $user = User::factory()->create(['access_scope' => 'selected']);
        $user->givePermissionTo('persons.create');
        $user->assignedOrganizations()->attach($allowed);
        $payload = ['name_bn' => 'নমুনা শিক্ষক', 'name_en' => 'Sample Teacher', 'memberships' => [['organization_id' => $allowed->id, 'member_type' => 'general'], ['organization_id' => $allowed->id, 'member_type' => 'life']]];
        $this->actingAs($user)->post(route('admin.member.store'), $payload)->assertSessionHasErrors('memberships.1.organization_id');
        $payload['memberships'] = [['organization_id' => $forbidden->id, 'member_type' => 'general']];
        $this->post(route('admin.member.store'), $payload)->assertSessionHasErrors('memberships.0.organization_id');
        $payload['memberships'] = [['organization_id' => '', 'member_type' => 'life']];
        $this->post(route('admin.member.store'), $payload)->assertSessionHasErrors('memberships.0.organization_id');
        $payload['memberships'] = [['organization_id' => '', 'member_type' => '']];
        $this->post(route('admin.member.store'), $payload)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('members', 1);
        $this->assertDatabaseCount('member_organization', 0);
    }

    public function test_edit_permissions_and_record_access_are_enforced(): void
    {
        $this->seed([PermissionSeeder::class, MembershipTypeSeeder::class]);
        $member = Member::factory()->create();
        $edit = route('admin.members.edit', $member);
        $update = route('admin.members.update', $member);
        $this->get($edit)->assertRedirect(route('login'));
        $user = User::factory()->create(['access_scope' => 'all']);
        $user->givePermissionTo('members.view');
        $this->actingAs($user)->get($edit)->assertForbidden();
        $this->put($update, [])->assertForbidden();
        $user->givePermissionTo('persons.edit');
        $this->get($edit)->assertOk();
        $user->update(['access_scope' => 'selected']);
        $this->get($edit)->assertNotFound();
        $this->put($update, [])->assertNotFound();
    }

    public function test_second_organization_filters_and_access_match_the_correct_membership_type(): void
    {
        $admin = $this->admin();
        $first = Organization::factory()->create(['status' => 'active']);
        $second = Organization::factory()->create(['status' => 'active']);
        $member = Member::factory()->create(['organization_id' => $first->id, 'member_type' => 'general']);
        $member->organizations()->attach($second, ['member_type' => 'life']);
        $this->actingAs($admin)->get(route('admin.members.index', ['organization_id' => $second->id, 'member_type' => 'life']))->assertViewHas('members', fn ($rows) => $rows->total() === 1);
        $this->get(route('admin.members.index', ['organization_id' => $second->id, 'member_type' => 'general']))->assertViewHas('members', fn ($rows) => $rows->total() === 0);
        $user = User::factory()->create(['access_scope' => 'selected']);
        $user->givePermissionTo(['members.view', 'persons.edit']);
        $user->assignedOrganizations()->attach($second);
        $this->actingAs($user)->get(route('admin.members.edit', $member))->assertOk();
        $this->get(route('admin.members.show', $member))->assertOk()->assertSee($first->name_bn)->assertSee($second->name_bn);
    }

    public function test_edit_prefills_geography_and_preserves_or_replaces_uploads(): void
    {
        Storage::fake('uploads');
        $admin = $this->admin();
        $division = GeographicArea::factory()->create();
        $district = GeographicArea::factory()->create(['type' => 'district', 'parent_id' => $division->id]);
        $member = Member::factory()->create(['division_id' => $division->id, 'district_id' => $district->id, 'father_name' => 'মো. আব্দুল করিম']);
        Storage::disk('uploads')->put('members/nid/old.pdf', 'old nid');
        $member->nid_softcopy_path = 'uploads/members/nid/old.pdf';
        $member->save();
        $this->actingAs($admin)->get(route('admin.members.edit', $member))->assertOk()->assertSee('মো. আব্দুল করিম')->assertViewHas('selected', fn ($selected) => $selected['district_id'] === $district->id);
        $payload = $member->only(Member::FORM_FIELDS);
        $this->put(route('admin.members.update', $member), $payload)->assertSessionHasNoErrors();
        Storage::disk('uploads')->assertExists('members/nid/old.pdf');
        $payload['nid_softcopy'] = UploadedFile::fake()->createWithContent('new.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF");
        $this->put(route('admin.members.update', $member), $payload)->assertSessionHasNoErrors();
        Storage::disk('uploads')->assertMissing('members/nid/old.pdf');
        Storage::disk('uploads')->assertExists(substr($member->fresh()->nid_softcopy_path, 8));
    }
}
