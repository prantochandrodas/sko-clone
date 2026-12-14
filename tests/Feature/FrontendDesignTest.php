<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class FrontendDesignTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_all_supplied_design_pages_render_with_shared_assets_and_navigation(): void
    {
        foreach (Route::getRoutes() as $route) {
            if ($route->parameterNames() !== [] || ! in_array('GET', $route->methods(), true) || collect($route->gatherMiddleware())->contains(fn (string $middleware): bool => $middleware === 'auth' || str_starts_with($middleware, 'auth:'))) {
                continue;
            }
            if ($route->getName() !== 'home' && ! str_starts_with($route->getName() ?? '', 'frontend.')) {
                continue;
            }

            $this->get(route($route->getName()))
                ->assertOk()
                ->assertSee('/assets/frontend/sko/css/style.css', false)
                ->assertSee('/assets/frontend/sko/js/main.js', false)
                ->assertSee(route('frontend.about'), false)
                ->assertDontSee('href="index.html"', false);
        }
    }

    public function test_frontend_login_posts_to_the_existing_authentication_endpoint(): void
    {
        $this->get(route('frontend.login'))->assertOk()
            ->assertSee('action="'.route('login.store').'"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('name="login"', false)
            ->assertSee('name="password"', false);
    }

    public function test_registration_is_a_live_multipart_form(): void
    {
        $this->get(route('frontend.registration'))->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('action="'.route('frontend.registration.store').'"', false)
            ->assertDontSee('data-design-preview', false);
    }
}
