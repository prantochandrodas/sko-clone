<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_home_renders_with_frontend_assets_and_public_navigation(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertViewIs('home')
            ->assertSee('/assets/frontend/sko/css/style.css', false)
            ->assertSee('/assets/frontend/sko/js/main.js', false)
            ->assertSee(route('frontend.member-services'), false);
    }

    public function test_dashboard_renders_with_shared_navigation_and_chart_assets(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('superadmin'));

        $response = $this->get('/admin/dashboard');

        $response->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSee('id="sidebar"', false)
            ->assertSee('id="growthChart"', false)
            ->assertSee('/assets/admin/style.css', false)
            ->assertSeeInOrder([
                'jquery-3.7.1.min.js',
                '/assets/admin/script.js',
                'chart.umd.min.js',
                '/assets/admin/dashboard.js',
            ], false);
    }
}
