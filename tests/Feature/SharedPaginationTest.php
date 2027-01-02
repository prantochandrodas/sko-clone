<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SharedPaginationTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['/admin/users', 'users'])]
    #[TestWith(['/admin/user-roles', 'users'])]
    #[TestWith(['/admin/roles', 'roles'])]
    #[TestWith(['/admin/permissions', 'permissions'])]
    #[TestWith(['/admin/organizations', 'organizations'])]
    #[TestWith(['/admin/organizations/activation', 'organizations'])]
    #[TestWith(['/admin/organization-types', 'organizationTypes'])]
    #[TestWith(['/admin/geography/division', 'areas'])]
    #[TestWith(['/admin/units', 'units'])]
    #[TestWith(['/admin/translations', 'translations'])]
    #[TestWith(['/admin/membership-types', 'membershipTypes'])]
    #[TestWith(['/admin/professions', 'professions'])]
    #[TestWith(['/admin/designations', 'designations'])]
    #[TestWith(['/admin/members', 'members'])]
    #[TestWith(['/admin/member', 'rows'])]
    #[TestWith(['/admin/memberships', 'rows'])]
    #[TestWith(['/admin/member-verification', 'rows'])]
    #[TestWith(['/admin/membership-applications', 'rows'])]
    #[TestWith(['/admin/membership-payments', 'rows'])]
    #[TestWith(['/admin/membership-status', 'rows'])]
    public function test_all_list_pages_share_the_pagination_controls_and_page_size(string $path, string $variable): void
    {
        $this->seed(PermissionSeeder::class);
        $admin = User::factory()->create(['access_scope' => 'all']);
        $admin->assignRole('superadmin');
        $response = $this->actingAs($admin)->get($path.'?per_page=10');
        $response->assertOk()->assertViewHas($variable, fn ($rows) => $rows->perPage() === 10)
            ->assertSee('class="app-pagination"', false)->assertSee('data-pagination-size')->assertSee('data-pagination-jump')
            ->assertSee('assets/admin/pagination.css')->assertSee('assets/admin/pagination.js');
        $this->assertSame(1, substr_count($response->getContent(), 'select2@4.0.13/dist/js/select2.min.js'));
    }

    public function test_controls_keep_the_current_route_nested_filters_and_valid_page_size(): void
    {
        $this->seed(PermissionSeeder::class);
        $admin = User::factory()->create(['access_scope' => 'all']);
        $admin->assignRole('superadmin');
        for ($index = 1; $index <= 24; $index++) {
            Role::create(['name' => 'Teacher Committee '.$index, 'guard_name' => 'web']);
        }
        $response = $this->actingAs($admin)->get(route('admin.roles.index', [
            'search' => 'Teacher Committee', 'filters' => ['status' => ['active', 'pending']],
            'per_page' => 10, 'page' => 2, 'view_member' => 999,
        ]));
        $response->assertOk()->assertViewHas('roles', fn ($rows) => $rows->currentPage() === 2 && $rows->firstItem() === 11 && $rows->lastItem() === 20 && $rows->total() === 24)
            ->assertSee('action="'.route('admin.roles.index').'"', false)
            ->assertSee('name="filters[status][0]" value="active"', false)
            ->assertSee('name="filters[status][1]" value="pending"', false)
            ->assertSee('search=Teacher%20Committee', false)->assertDontSee('name="view_member"', false);
        $this->from(route('admin.roles.index'))->get(route('admin.roles.index', ['per_page' => 999]))->assertSessionHasErrors('per_page');
        $this->get(route('admin.roles.index', ['per_page' => '']))->assertOk()->assertViewHas('roles', fn ($rows) => $rows->perPage() === system_per_page());
    }
}
