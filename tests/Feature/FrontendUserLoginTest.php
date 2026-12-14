<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Auth;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class FrontendUserLoginTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['email'])]
    #[TestWith(['username'])]
    public function test_existing_users_can_sign_in_from_the_frontend_user_tab(string $field): void
    {
        $user = User::factory()->create(['email' => 'teacher@example.test', 'username' => 'teacher-demo', 'status' => 'active']);

        $this->from(route('frontend.login'))->post(route('login.store'), ['login' => $user->$field, 'password' => 'password', 'login_tab' => 'officer', 'remember' => '1'])
            ->assertRedirect(route('admin.dashboard'))->assertCookie(Auth::guard('web')->getRecallerName());

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_failed_frontend_login_keeps_the_user_tab_and_does_not_flash_the_password(): void
    {
        $user = User::factory()->create();

        $this->from(route('frontend.login'))->post(route('login.store'), ['login' => $user->email, 'password' => 'incorrect', 'login_tab' => 'officer'])
            ->assertRedirect(route('frontend.login'))->assertSessionHasErrors('login')
            ->assertSessionHas('_old_input.login_tab', 'officer')->assertSessionMissing('_old_input.password');

        $this->assertGuest();
        $this->get(route('frontend.login'))->assertOk()->assertSee('id="officer-login" class="login-form active"', false);
    }

    public function test_inactive_users_cannot_sign_in_from_the_frontend(): void
    {
        $user = User::factory()->create(['status' => 'inactive']);

        $this->from(route('frontend.login'))->post(route('login.store'), ['login' => $user->email, 'password' => 'password', 'login_tab' => 'officer'])
            ->assertRedirect(route('frontend.login'))->assertSessionHasErrors('login');

        $this->assertGuest();
        $this->assertNull($user->fresh()->last_login_at);
    }
}
