<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\MembershipApplicationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class MembershipApplicationTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function reviewer(): User
    {
        $user = User::factory()->create(['access_scope' => 'all']);
        foreach (['view', 'review', 'decide'] as $action) {
            $user->givePermissionTo(Permission::findOrCreate('membership-applications.'.$action, 'web'));
        }

        return $user;
    }

    private function memberships(): array
    {
        $member = Member::factory()->create(['organization_id' => null, 'status' => 'pending']);
        $organizations = Organization::factory()->count(2)->create(['status' => 'active']);
        $member->organizations()->sync($organizations->mapWithKeys(fn ($organization): array => [$organization->id => ['member_type' => 'general']])->all());

        return [$member, $organizations];
    }

    public function test_each_member_organization_pair_is_a_separate_paginated_application(): void
    {
        [$member,$organizations] = $this->memberships();
        $user = $this->reviewer();

        $this->actingAs($user)->get(route('admin.membership-applications.index'))
            ->assertOk()->assertViewHas('rows', fn ($rows): bool => $rows->total() === 2)
            ->assertSee('APP-'.$member->id.'-'.$organizations[0]->id)
            ->assertSee('APP-'.$member->id.'-'.$organizations[1]->id)
            ->assertSee('pagination', false)->assertDontSee('Forms do not save records');
    }

    public function test_approval_changes_only_the_selected_organization_and_records_history(): void
    {
        [$member,$organizations] = $this->memberships();
        $user = $this->reviewer();
        $url = route('admin.membership-applications.update', ['person' => $member->id, 'organization' => $organizations[0]->id]);

        $this->actingAs($user)->post($url, ['decision' => 'approve', 'remarks' => 'তথ্য যাচাই করা হয়েছে', 'starts_at' => '2026-11-23', 'expires_at' => '2027-11-23'])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.membership-applications.show', ['person' => $member->id, 'organization_id' => $organizations[0]->id]));

        $first = MembershipApplication::where('member_id', $member->id)->where('organization_id', $organizations[0]->id)->firstOrFail();
        $second = MembershipApplication::where('member_id', $member->id)->where('organization_id', $organizations[1]->id)->firstOrFail();
        $this->assertSame('approved', $first->application_status);
        $this->assertSame('pending', $second->application_status);
        $this->assertSame($user->id, $first->reviewed_by);
        $this->assertSame('2027-11-23', $first->expires_at->toDateString());
        $this->assertCount(1, $first->review_history);
        $this->assertSame('pending', $member->fresh()->status);
        $this->get(route('admin.membership-applications.show', ['person' => $member->id, 'organization_id' => $organizations[0]->id]))->assertOk()->assertSee('তথ্য যাচাই করা হয়েছে');
    }

    public function test_rejection_requires_remarks_and_dates_must_be_valid(): void
    {
        [$member,$organizations] = $this->memberships();
        $url = route('admin.membership-applications.update', ['person' => $member->id, 'organization' => $organizations[0]->id]);

        $this->actingAs($this->reviewer())->post($url, ['decision' => 'reject'])->assertSessionHasErrors('remarks');
        $this->post($url, ['decision' => 'approve', 'starts_at' => '2027-11-23', 'expires_at' => '2026-11-23'])->assertSessionHasErrors('expires_at');
        $this->assertSame(2, MembershipApplication::where('application_status', 'pending')->count());
    }

    public function test_viewing_does_not_grant_decision_permission(): void
    {
        [$member,$organizations] = $this->memberships();
        $user = User::factory()->create(['access_scope' => 'all']);
        $user->givePermissionTo(Permission::findOrCreate('membership-applications.view', 'web'));
        $user->givePermissionTo(Permission::findOrCreate('membership-applications.review', 'web'));

        $this->actingAs($user)->get(route('admin.membership-applications.show', ['person' => $member->id, 'organization_id' => $organizations[0]->id]))->assertOk()->assertDontSee('name="decision"', false);
        $this->post(route('admin.membership-applications.update', ['person' => $member->id, 'organization' => $organizations[0]->id]), ['decision' => 'approve'])->assertForbidden();
        $this->post(route('admin.membership-applications.bulk'), ['applications' => [$member->id.':'.$organizations[0]->id], 'decision' => 'approve'])->assertForbidden();
        $this->assertSame(2, MembershipApplication::where('application_status', 'pending')->count());
    }

    public function test_organization_access_does_not_leak_other_applications_for_the_same_member(): void
    {
        [$member,$organizations] = $this->memberships();
        $user = $this->reviewer();
        $user->update(['access_scope' => 'selected']);
        $user->assignedOrganizations()->attach($organizations[0]->id);

        $this->actingAs($user)->get(route('admin.membership-applications.index'))->assertOk()
            ->assertViewHas('rows', fn ($rows): bool => $rows->total() === 1 && $rows->first()->organization_id === $organizations[0]->id);
        $this->get(route('admin.membership-applications.show', ['person' => $member->id, 'organization_id' => $organizations[1]->id]))->assertNotFound();
        $this->post(route('admin.membership-applications.update', ['person' => $member->id, 'organization' => $organizations[1]->id]), ['decision' => 'approve'])->assertNotFound();
        $this->post(route('admin.membership-applications.update', ['person' => $member->id, 'organization' => $organizations[0]->id]), ['decision' => 'approve'])->assertSessionHasNoErrors();
    }

    public function test_search_organization_status_and_pagination_filters_use_real_rows(): void
    {
        [$member,$organizations] = $this->memberships();
        DB::table('member_organization')->where('member_id', $member->id)->where('organization_id', $organizations[0]->id)->update(['application_status' => 'approved']);

        $this->actingAs($this->reviewer())->get(route('admin.membership-applications.index', ['search' => $member->member_code, 'organization_id' => $organizations[0]->id, 'status' => 'approved', 'per_page' => 10]))
            ->assertOk()->assertViewHas('rows', fn ($rows): bool => $rows->total() === 1 && $rows->perPage() === 10);
    }

    public function test_member_edits_preserve_application_decisions_for_existing_organizations(): void
    {
        [$member, $organizations] = $this->memberships();
        $user = $this->reviewer();
        $user->givePermissionTo(Permission::findOrCreate('persons.edit', 'web'));
        DB::table('member_organization')->where('member_id', $member->id)->where('organization_id', $organizations[0]->id)
            ->update(['application_status' => 'rejected', 'review_note' => 'Saved review']);

        $this->actingAs($user)->put(route('admin.members.update', $member), [
            'name_bn' => $member->name_bn, 'name_en' => $member->name_en,
            'memberships' => $organizations->map(fn (Organization $organization): array => ['organization_id' => $organization->id])->all(),
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('member_organization', ['member_id' => $member->id, 'organization_id' => $organizations[0]->id, 'application_status' => 'rejected', 'review_note' => 'Saved review']);
        $this->assertDatabaseHas('member_organization', ['member_id' => $member->id, 'organization_id' => $organizations[1]->id, 'application_status' => 'pending']);
    }

    public function test_adding_an_organization_to_an_active_member_does_not_bypass_approval(): void
    {
        $member = Member::factory()->create(['organization_id' => null, 'status' => 'active']);
        $organization = Organization::factory()->create(['status' => 'active']);
        $user = User::factory()->create(['access_scope' => 'all']);
        $user->givePermissionTo(Permission::findOrCreate('persons.edit', 'web'));

        $this->actingAs($user)->put(route('admin.members.update', $member), [
            'name_bn' => $member->name_bn, 'name_en' => $member->name_en,
            'memberships' => [['organization_id' => $organization->id]],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('member_organization', ['member_id' => $member->id, 'organization_id' => $organization->id, 'application_status' => 'pending']);
    }

    public function test_factory_and_backfill_do_not_duplicate_pairs_or_overwrite_reviewed_applications(): void
    {
        $application = MembershipApplication::factory()->create(['application_status' => 'rejected']);
        $application->member->update(['organization_id' => $application->organization_id]);

        $this->seed(MembershipApplicationSeeder::class);
        $this->seed(MembershipApplicationSeeder::class);

        $this->assertDatabaseCount('member_organization', 1);
        $this->assertDatabaseHas('member_organization', ['member_id' => $application->member_id, 'organization_id' => $application->organization_id, 'application_status' => 'rejected']);
    }

    public function test_bulk_decisions_update_only_the_selected_application_pairs(): void
    {
        [$member, $organizations] = $this->memberships();
        $extra = Organization::factory()->create(['status' => 'active']);
        $member->organizations()->attach($extra->id);

        $this->actingAs($this->reviewer())->post(route('admin.membership-applications.bulk'), [
            'applications' => [$member->id.':'.$organizations[0]->id, $member->id.':'.$organizations[1]->id],
            'decision' => 'approve', 'remarks' => 'Verified teacher memberships',
        ])->assertRedirect(route('admin.membership-applications.index'))->assertSessionHasNoErrors();

        $this->assertSame(2, MembershipApplication::where('application_status', 'approved')->count());
        $this->assertDatabaseHas('member_organization', ['member_id' => $member->id, 'organization_id' => $extra->id, 'application_status' => 'pending']);
    }

    public function test_bulk_decisions_roll_back_when_any_selected_application_is_outside_access(): void
    {
        [$member, $organizations] = $this->memberships();
        $user = $this->reviewer();
        $user->update(['access_scope' => 'selected']);
        $user->assignedOrganizations()->attach($organizations[0]->id);

        $this->actingAs($user)->post(route('admin.membership-applications.bulk'), [
            'applications' => [$member->id.':'.$organizations[0]->id, $member->id.':'.$organizations[1]->id],
            'decision' => 'approve',
        ])->assertNotFound();

        $this->assertSame(2, MembershipApplication::where('application_status', 'pending')->count());
        $this->assertSame(0, MembershipApplication::whereNotNull('reviewed_at')->count());
    }

    public function test_bulk_rejection_requires_selection_and_remarks(): void
    {
        [$member, $organizations] = $this->memberships();

        $this->actingAs($this->reviewer())->post(route('admin.membership-applications.bulk'), ['decision' => 'approve'])->assertSessionHasErrors('applications');
        $this->post(route('admin.membership-applications.bulk'), ['decision' => 'reject', 'applications' => [$member->id.':'.$organizations[0]->id]])->assertSessionHasErrors('remarks');

        $this->assertSame(2, MembershipApplication::where('application_status', 'pending')->count());
    }

    public function test_review_design_renders_real_document_preview_and_workflow(): void
    {
        [$member, $organizations] = $this->memberships();
        $member->photo_path = 'uploads/members/photos/teacher.png';
        $member->save();

        $this->actingAs($this->reviewer())->get(route('admin.membership-applications.show', ['person' => $member->id, 'organization_id' => $organizations[0]->id, 'document' => 'photo']))
            ->assertOk()->assertSee('membership-applications.css', false)
            ->assertSee('ma-workflow', false)->assertSee('ma-document-preview', false)
            ->assertSee(asset($member->photo_path), false)->assertSee('type="radio" name="decision"', false);
    }

    public function test_nonexistent_member_organization_pair_cannot_be_reviewed_or_updated(): void
    {
        [$member,$organizations] = $this->memberships();
        $other = Organization::factory()->create(['status' => 'active']);

        $this->actingAs($this->reviewer())->get(route('admin.membership-applications.show', ['person' => $member->id, 'organization_id' => $other->id]))->assertNotFound();
        $this->post(route('admin.membership-applications.update', ['person' => $member->id, 'organization' => $other->id]), ['decision' => 'approve'])->assertNotFound();
    }
}
