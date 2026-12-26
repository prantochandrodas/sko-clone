<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class MemberCorrectionWorkflowTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function member(string $status = 'pending'): Member
    {
        $user = User::factory()->create(['email' => 'teacher@example.test', 'phone' => '01700000001', 'access_scope' => 'selected']);

        return Member::factory()->create(['user_id' => $user->id, 'status' => $status, 'organization_id' => null, 'name_en' => 'Private Teacher', 'father_name' => 'Abdul Karim', 'mother_name' => 'Salma Begum', 'email' => $user->email, 'phone' => $user->phone, 'nid' => '9000000001', 'gender' => 'female', 'birth_date' => '1987-04-15', 'institution' => 'Dhaka Teacher Training College']);
    }

    private function payload(Member $member): array
    {
        return [...$member->only(['name_bn', 'name_en', 'father_name', 'mother_name', 'email', 'phone', 'nid', 'gender', 'institution']), 'birth_date' => '1987-04-15', 'declaration' => '1'];
    }

    public function test_pending_members_can_login_but_only_see_status_and_logout(): void
    {
        $member = $this->member();

        $this->from(route('frontend.login'))->post(route('frontend.login.store'), ['login' => $member->user->email, 'password' => 'password', 'login_tab' => 'member'])->assertRedirect(route('frontend.profile'));
        $this->get(route('frontend.profile'))->assertOk()->assertViewIs('frontend.member-status')
            ->assertSee($member->member_code)->assertDontSee($member->nid)->assertDontSee('name="nid"', false)
            ->assertDontSee('id="mainNav"', false)->assertDontSee(route('frontend.profile.edit'), false);
        $this->get(route('frontend.registration'))->assertRedirect(route('frontend.profile'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->post(route('frontend.registration.draft'), ['name_bn' => 'Forged draft'])->assertForbidden();
        $this->post(route('frontend.registration.store'), [])->assertForbidden();
        $this->put(route('frontend.profile.update'), $this->payload($member))->assertForbidden();
        $this->post(route('locale.update'), ['locale' => 'en'])->assertSessionHas('locale', 'en');
        $this->post(route('frontend.logout'))->assertRedirect(route('frontend.login'));
        $this->assertGuest();
    }

    public function test_correction_request_unlocks_only_the_owners_information_form(): void
    {
        $member = $this->member();
        $organization = Organization::factory()->create(['status' => 'active']);
        $member->organizations()->attach($organization->id, ['application_status' => 'correction', 'review_note' => 'Please correct your institution']);

        $this->actingAs($member->user, 'member')->get(route('frontend.profile'))->assertOk()->assertSee('Please correct your institution')->assertSee(route('frontend.profile.edit'), false);
        $this->get(route('frontend.profile.edit'))->assertOk()->assertSee('value="Private Teacher"', false)
            ->assertSee('name="nid"', false)->assertDontSee('name="password"', false)
            ->assertDontSee('name="memberships[0][organization_id]"', false)
            ->assertDontSee('formaction="'.route('frontend.registration.draft').'"', false);
    }

    public function test_corrected_information_is_saved_and_only_correction_applications_return_to_pending(): void
    {
        Storage::fake('uploads');
        $member = $this->member('correction');
        $organizations = Organization::factory()->count(2)->create(['status' => 'active']);
        $member->organizations()->attach($organizations[0]->id, ['application_status' => 'correction', 'review_note' => 'Correct your name']);
        $member->organizations()->attach($organizations[1]->id, ['application_status' => 'pending']);
        $password = $member->user->password;
        $other = Member::factory()->create(['name_en' => 'Other private teacher']);

        $this->actingAs($member->user, 'member')->put(route('frontend.profile.update'), [
            ...$this->payload($member), 'name_en' => 'Corrected Teacher', 'email' => 'corrected@example.test', 'user_id' => $other->user_id, 'status' => 'active', 'access_scope' => 'all', 'roles' => ['superadmin'], 'password' => 'attacker-password', 'memberships' => [['organization_id' => $organizations[1]->id, 'member_type' => 'life']],
        ])->assertRedirect(route('frontend.profile'))->assertSessionHasNoErrors();

        $member->refresh();
        $this->assertSame('Corrected Teacher', $member->name_en);
        $this->assertSame('pending', $member->status);
        $this->assertSame('Other private teacher', $other->fresh()->name_en);
        $user = $member->user()->firstOrFail();
        $this->assertSame('corrected@example.test', $user->email);
        $this->assertSame($password, $user->password);
        $this->assertSame('selected', $user->access_scope);
        $this->assertCount(0, $user->roles);
        $this->assertCount(2, $member->organizations);
        $application = MembershipApplication::where('member_id', $member->id)->where('organization_id', $organizations[0]->id)->firstOrFail();
        $this->assertSame('pending', $application->application_status);
        $this->assertSame('member', $application->review_history[0]['actor_type']);
        $this->put(route('frontend.profile.update'), $this->payload($member))->assertForbidden();
        $this->get(route('frontend.profile'))->assertViewIs('frontend.member-status')->assertDontSee(route('frontend.profile.edit'), false);
    }

    #[TestWith(['active'])]
    #[TestWith(['pending'])]
    #[TestWith(['suspended'])]
    #[TestWith(['inactive'])]
    public function test_information_updates_are_denied_without_an_allowed_correction_request(string $status): void
    {
        $member = $this->member($status);

        $this->actingAs($member->user, 'member')->put(route('frontend.profile.update'), [...$this->payload($member), 'name_en' => 'Unauthorized change'])->assertForbidden();

        $this->assertSame('Private Teacher', $member->fresh()->name_en);
    }

    public function test_approval_unlocks_normal_profile_and_correction_locks_it_again(): void
    {
        $member = $this->member();
        $organization = Organization::factory()->create(['status' => 'active']);
        $member->organizations()->attach($organization->id, ['application_status' => 'pending']);
        $reviewer = User::factory()->create(['access_scope' => 'all']);
        $reviewer->givePermissionTo(Permission::findOrCreate('membership-applications.decide', 'web'));
        $url = route('admin.membership-applications.update', ['person' => $member->id, 'organization' => $organization->id]);

        Auth::guard('member')->logout();
        $this->actingAs($reviewer, 'web')->post($url, ['decision' => 'approve'])->assertSessionHasNoErrors();
        $this->assertSame('pending', $member->fresh()->status);
        $reviewer->givePermissionTo(Permission::findOrCreate('persons.edit', 'web'));
        $this->put(route('admin.members.status.update', $member->id), ['status' => 'active'])->assertSessionHasNoErrors();
        $this->assertSame('active', $member->fresh()->status);
        $this->actingAs($member->user, 'member')->get(route('frontend.profile'))->assertViewIs('frontend.profile');
        Auth::guard('member')->logout();
        $this->actingAs($reviewer, 'web')->post($url, ['decision' => 'correction', 'remarks' => 'Please check your NID'])->assertSessionHasNoErrors();
        $this->assertSame('correction', $member->fresh()->status);
        $this->actingAs($member->user, 'member')->get(route('frontend.profile'))->assertViewIs('frontend.member-status')->assertSee(route('frontend.profile.edit'), false);
    }
}
