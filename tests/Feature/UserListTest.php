<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class UserListTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_list_renders_with_filters_and_page_assets(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('superadmin'));

        $response = $this->get('/admin/users');

        $response->assertOk()
            ->assertViewIs('admin.users.index')
            ->assertSee('User Management')
            ->assertDontSee('Sample data')
            ->assertSee('id="userFilters"', false)
            ->assertSee('id="selectedUserProfile"', false)
            ->assertSee('/assets/admin/users.css', false)
            ->assertSee('/assets/admin/users.js', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_create_user_form_renders_visible_profile_access_and_role_sections(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('superadmin'));

        $response = $this->get('/admin/users/create');

        $response->assertOk()
            ->assertViewIs('admin.users.create')
            ->assertSee('Create User')
            ->assertSee('id="createUserForm"', false)
            ->assertSee('id="user-profile"', false)
            ->assertSee('id="user-access"', false)
            ->assertSee('id="user-roles"', false)
            ->assertDontSee('class="create-step"', false)
            ->assertSee('data-picker="organizations"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('name="photo"', false)
            ->assertSee('/assets/admin/user-create.css', false)
            ->assertSee('/assets/admin/user-create.js', false);
    }

    public function test_user_list_links_to_the_create_form(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('superadmin'));

        $response = $this->get('/admin/users');

        $response->assertOk()
            ->assertSee(route('admin.users.create'), false)
            ->assertSee('Create User');
    }

    public function test_dashboard_menu_links_to_the_user_list(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('superadmin'));

        $response = $this->get('/admin/dashboard');

        $response->assertOk()
            ->assertSee(route('admin.users.index'), false)
            ->assertSee('User List');
    }
}
