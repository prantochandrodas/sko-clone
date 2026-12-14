<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Auth;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_guests_can_view_the_login_form(): void
    {
        $this->get('/login')->assertOk()->assertViewIs('auth.login')
            ->assertSee('name="login"', false)
            ->assertSee('autocomplete="current-password"', false)
            ->assertSee('/assets/admin/auth.css', false)
            ->assertSee('/assets/admin/auth.js', false);
    }

    #[TestWith(['/admin/dashboard'])]
    #[TestWith(['/admin/users'])]
    #[TestWith(['/admin/users/create'])]
    #[TestWith(['/admin/roles'])]
    #[TestWith(['/admin/permissions'])]
    #[TestWith(['/admin/user-roles'])]
    public function test_admin_routes_redirect_guests_to_login(string $path): void
    {
        $this->get($path)->assertRedirect(route('login'));
    }

    public function test_seeded_superadmin_can_log_in_with_username_and_requested_password(): void
    {
        $this->seed(SuperAdminSeeder::class);
        $admin = User::query()->where('username', 'superadmin')->firstOrFail();
        $this->freezeTime();

        $response = $this->post('/login', ['login' => 'superadmin', 'password' => '12345']);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertSame(now()->toDateTimeString(), $admin->fresh()->last_login_at->toDateTimeString());
    }

    public function test_users_can_log_in_by_email_and_be_remembered(): void
    {
        $user = User::factory()->create(['email' => 'reader@example.test']);

        $response = $this->post('/login', ['login' => '  READER@EXAMPLE.TEST  ', 'password' => 'password', 'remember' => '1']);

        $response->assertRedirect(route('admin.dashboard'))->assertCookie(Auth::guard('web')->getRecallerName());
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_redirects_to_the_intended_admin_page_and_regenerates_the_session(): void
    {
        $this->seed(SuperAdminSeeder::class);
        $this->get('/admin/roles')->assertRedirect(route('login'));
        $sessionId = session()->getId();

        $this->post('/login', ['login' => 'superadmin', 'password' => '12345'])->assertRedirect(route('admin.roles.index'));

        $this->assertNotSame($sessionId, session()->getId());
        $this->get('/admin/roles')->assertOk();
    }

    public function test_invalid_password_does_not_authenticate_or_flash_password(): void
    {
        $user = User::factory()->create();

        $response = $this->from('/login')->post('/login', ['login' => $user->email, 'password' => 'wrong-password']);

        $response->assertRedirect('/login')->assertSessionHasErrors('login')->assertSessionMissing('_old_input.password');
        $this->assertGuest();
        $this->assertNull($user->fresh()->last_login_at);
    }

    #[TestWith(['inactive'])]
    #[TestWith(['pending'])]
    public function test_inactive_and_pending_accounts_cannot_log_in(string $status): void
    {
        $user = User::factory()->create(['status' => $status]);

        $this->post('/login', ['login' => $user->email, 'password' => 'password'])->assertSessionHasErrors('login');

        $this->assertGuest();
        $this->assertNull($user->fresh()->last_login_at);
    }

    public function test_account_disabled_after_login_is_logged_out_by_middleware(): void
    {
        $user = User::factory()->create(['status' => 'inactive']);

        $this->actingAs($user)->get('/admin/dashboard')->assertRedirect(route('login'))->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_login_validates_missing_credentials(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['login', 'password']);

        $this->assertGuest();
    }

    public function test_repeated_login_attempts_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['login' => 'unknown-user', 'password' => 'incorrect'])->assertSessionHasErrors('login');
        }

        $this->post('/login', ['login' => 'unknown-user', 'password' => 'incorrect'])->assertStatus(429);
        $this->assertGuest();
    }

    public function test_logged_in_users_are_redirected_away_from_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/login')->assertRedirect(route('admin.dashboard'));
    }

    public function test_dashboard_header_displays_signed_in_name_and_role_with_logout(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create(['name' => 'Signed In Administrator']);
        $user->assignRole('superadmin');

        $this->actingAs($user)->get('/admin/dashboard')->assertOk()
            ->assertSee('Signed In Administrator')
            ->assertSee('superadmin')
            ->assertSee(route('logout'), false)
            ->assertSee('aria-label="Logout"', false);
    }

    public function test_header_escapes_user_names(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $name = '<script>alert(1)</script>';
        $user = User::factory()->create(['name' => $name]);
        $user->assignRole('superadmin');

        $this->actingAs($user)->get('/admin/dashboard')->assertOk()->assertSee($name)->assertDontSee($name, false);
    }

    public function test_authenticated_users_still_need_the_page_permission(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/users/create')->assertForbidden();
    }

    public function test_logout_invalidates_the_session_and_returns_to_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->withSession(['private-value' => 'secret'])->post('/logout')
            ->assertRedirect(route('login'))->assertSessionMissing('private-value');

        $this->assertGuest();
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_logout_only_accepts_post_requests(): void
    {
        $this->get('/logout')->assertStatus(405);
    }
}
