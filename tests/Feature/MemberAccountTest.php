<?php

namespace Tests\Feature;

use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class MemberAccountTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function payload(): array
    {
        return ['name_bn' => 'ফারহানা আক্তার', 'name_en' => 'Farhana Akter', 'father_name' => 'আব্দুল করিম', 'mother_name' => 'সালমা বেগম', 'gender' => 'female', 'birth_date' => '1987-04-15', 'nid' => '9000000001', 'phone' => '01700000001', 'institution' => 'ঢাকা শিক্ষক প্রশিক্ষণ কলেজ', 'email' => 'teacher@example.test', 'password' => 'member-password-123', 'password_confirmation' => 'member-password-123', 'declaration' => '1', 'photo' => UploadedFile::fake()->createWithContent('portrait.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='))];
    }

    public function test_registration_creates_a_linked_hashed_account_with_no_admin_access(): void
    {
        Storage::fake('uploads');

        $this->post(route('frontend.registration.store'), [...$this->payload(), 'status' => 'active', 'access_scope' => 'all', 'roles' => ['superadmin']])->assertSessionHasNoErrors();

        $member = Member::firstOrFail();
        $user = $member->user;
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('member-password-123', $user->password));
        $this->assertNotSame('member-password-123', $user->password);
        $this->assertSame('selected', $user->access_scope);
        $this->assertSame('pending', $member->status);
        $this->assertSame(strtolower($member->member_code), $user->username);
        $this->assertCount(0, $user->roles);
        $this->actingAs($user, 'member')->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.members.index'))->assertRedirect(route('login'));
    }

    #[TestWith(['email'])]
    #[TestWith(['member_code'])]
    public function test_registered_members_can_log_in_and_are_sent_to_their_own_profile(string $identifier): void
    {
        Storage::fake('uploads');
        $this->post(route('frontend.registration.store'), $this->payload())->assertSessionHasNoErrors();
        $member = Member::firstOrFail();
        $sessionId = session()->getId();

        $this->withSession(['url.intended' => route('admin.members.index')])->from(route('frontend.login'))->post(route('frontend.login.store'), ['login' => $member->$identifier, 'password' => 'member-password-123', 'login_tab' => 'member'])
            ->assertRedirect(route('frontend.profile'));

        $this->assertAuthenticatedAs($member->user, 'member');
        $this->assertNotSame($sessionId, session()->getId());
        $this->get(route('frontend.profile'))->assertOk()->assertViewIs('frontend.member-status')->assertSee($member->member_code);
    }

    public function test_profile_is_private_and_cannot_be_switched_to_another_member(): void
    {
        $user = User::factory()->create(['access_scope' => 'selected']);
        $division = GeographicArea::factory()->create(['type' => 'division', 'name_en' => 'Dhaka']);
        $own = Member::factory()->create(['user_id' => $user->id, 'name_en' => 'Private Teacher One', 'division_id' => $division->id]);
        $other = Member::factory()->create(['name_en' => 'Other Private Teacher']);

        $this->actingAs($user, 'member')->withSession(['locale' => 'en'])->get(route('frontend.profile', ['member' => $other->id]))
            ->assertOk()->assertSee($own->member_code)->assertSee('Dhaka')->assertDontSee($other->member_code)->assertDontSee('Other Private Teacher');
    }

    public function test_guest_and_users_without_a_linked_member_cannot_view_member_profiles(): void
    {
        $this->get(route('frontend.profile'))->assertRedirect(route('frontend.login'));
        $this->actingAs(User::factory()->create())->get(route('frontend.profile'))->assertRedirect(route('frontend.login'));
    }

    public function test_password_confirmation_is_required_and_passwords_are_not_flashed(): void
    {
        Storage::fake('uploads');

        $this->post(route('frontend.registration.store'), [...$this->payload(), 'password_confirmation' => 'different-password'])
            ->assertSessionHasErrors('password')->assertSessionMissing('_old_input.password')->assertSessionMissing('_old_input.password_confirmation');

        $this->assertDatabaseCount('members', 0);
        $this->assertDatabaseCount('users', 0);
    }

    #[TestWith(['email'])]
    #[TestWith(['phone'])]
    public function test_existing_accounts_cannot_be_claimed_by_public_registration(string $field): void
    {
        Storage::fake('uploads');
        $payload = $this->payload();
        User::factory()->create([$field => $payload[$field]]);

        $this->post(route('frontend.registration.store'), $payload)->assertSessionHasErrors($field);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('members', 0);
    }

    public function test_auto_approval_setting_controls_initial_member_status(): void
    {
        Storage::fake('uploads');
        SystemSetting::factory()->create(['values' => [...SystemSetting::defaults(), 'auto_approve_membership' => true]]);

        $this->post(route('frontend.registration.store'), $this->payload())->assertSessionHasNoErrors();

        $this->assertDatabaseHas('members', ['status' => 'active', 'email' => 'teacher@example.test']);
    }

    public function test_member_list_has_a_status_column_and_status_filter(): void
    {
        $user = User::factory()->create(['access_scope' => 'all']);
        $user->givePermissionTo(Permission::findOrCreate('members.view', 'web'));
        $pending = Member::factory()->create(['status' => 'pending']);
        $active = Member::factory()->create(['status' => 'active']);

        $this->actingAs($user)->get(route('admin.members.index', ['status' => 'pending']))->assertOk()
            ->assertSee('name="status"', false)->assertSee('md-state-pending', false)->assertSee($pending->member_code)->assertDontSee($active->member_code);
    }
}
