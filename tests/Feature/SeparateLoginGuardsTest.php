<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class SeparateLoginGuardsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_member_login_authenticates_only_the_member_guard_and_cannot_open_admin(): void
    {
        $account = User::factory()->create();
        Member::factory()->create(['user_id' => $account->id, 'status' => 'active']);
        $account->givePermissionTo(Permission::findOrCreate('dashboard.view', 'web'));

        $this->post(route('frontend.login.store'), ['login' => $account->email, 'password' => 'password', 'remember' => '1'])
            ->assertRedirect(route('frontend.profile'))->assertCookie(Auth::guard('member')->getRecallerName());

        $this->assertAuthenticatedAs($account, 'member');
        $this->assertGuest('web');
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->post(route('admin.users.store'), [])->assertRedirect(route('login'));
        Auth::forgetGuards();
        $this->get(route('frontend.profile'))->assertOk();
        $this->assertAuthenticatedAs($account, 'member');
        $this->assertGuest('web');
    }

    public function test_member_credentials_are_rejected_by_staff_login_even_with_a_staff_permission(): void
    {
        $account = User::factory()->create();
        Member::factory()->create(['user_id' => $account->id]);
        $account->givePermissionTo(Permission::findOrCreate('dashboard.view', 'web'));

        $this->post(route('login.store'), ['login' => $account->email, 'password' => 'password', 'login_tab' => 'officer'])
            ->assertSessionHasErrors('login');

        $this->assertGuest('web');
        $this->assertGuest('member');
    }

    public function test_staff_credentials_cannot_authenticate_the_member_guard(): void
    {
        $staff = User::factory()->create();

        $this->post(route('frontend.login.store'), ['login' => $staff->email, 'password' => 'password'])
            ->assertSessionHasErrors('login');

        $this->assertGuest('member');
        $this->actingAs($staff, 'web')->get(route('frontend.profile'))->assertRedirect(route('frontend.login'));
    }

    public function test_member_logout_preserves_an_independent_staff_session(): void
    {
        $staff = User::factory()->create();
        $account = User::factory()->create();
        Member::factory()->create(['user_id' => $account->id, 'status' => 'active']);
        $this->actingAs($staff, 'web')->actingAs($account, 'member');

        $this->post(route('frontend.logout'))->assertRedirect(route('frontend.login'));

        $this->assertGuest('member');
        $this->assertAuthenticatedAs($staff, 'web');
    }

    public function test_staff_logout_preserves_an_independent_member_session(): void
    {
        $staff = User::factory()->create();
        $account = User::factory()->create();
        Member::factory()->create(['user_id' => $account->id, 'status' => 'active']);
        $this->actingAs($account, 'member')->actingAs($staff, 'web');

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest('web');
        $this->assertAuthenticatedAs($account, 'member');
    }

    public function test_a_member_linked_to_an_existing_staff_session_is_denied_admin_access(): void
    {
        $account = User::factory()->create();
        $account->givePermissionTo(Permission::findOrCreate('dashboard.view', 'web'));
        $this->actingAs($account, 'web');
        Member::factory()->create(['user_id' => $account->id, 'status' => 'active']);

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->assertGuest('web');
    }
}
