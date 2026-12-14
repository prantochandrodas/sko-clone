<?php

namespace Tests\Feature;

use App\Models\Designation;
use App\Models\User;
use Database\Seeders\DesignationSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class DesignationTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['GET', 'index', 'view'])]
    #[TestWith(['GET', 'create', 'create'])]
    #[TestWith(['POST', 'store', 'create'])]
    #[TestWith(['GET', 'edit', 'edit'])]
    #[TestWith(['PUT', 'update', 'edit'])]
    #[TestWith(['DELETE', 'destroy', 'delete'])]
    public function test_each_action_requires_its_permission(string $method, string $action, string $permission): void
    {
        $this->seed(PermissionSeeder::class);
        $designation = Designation::factory()->create();
        $url = route('admin.designations.'.$action, in_array($action, ['edit', 'update', 'destroy'], true) ? $designation : []);
        $this->call($method, $url)->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->actingAs($user)->call($method, $url)->assertForbidden();
        $user->givePermissionTo('designations.'.$permission);
        $this->call($method, $url, ['name_bn' => 'শিক্ষক', 'name_en' => 'Teacher'])->assertStatus($method === 'GET' ? 200 : 302);
    }

    public function test_admin_can_create_search_update_and_delete_designations(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('superadmin');
        $this->actingAs($user)->post(route('admin.designations.store'), ['name_bn' => 'শিক্ষক', 'name_en' => 'Teacher'])->assertRedirect(route('admin.designations.index'))->assertSessionHasNoErrors();
        $designation = Designation::firstOrFail();
        $this->get(route('admin.designations.index', ['search' => 'Teacher']))->assertOk()->assertSee('Teacher')->assertSee(route('admin.designations.create'));
        $this->get(route('admin.designations.index', ['search' => 'Unmatched']))->assertViewHas('designations', fn ($rows) => $rows->total() === 0);
        $this->put(route('admin.designations.update', $designation), ['name_bn' => 'অধ্যাপক', 'name_en' => 'Professor'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('designations', ['id' => $designation->id, 'name_en' => 'Professor']);
        $this->delete(route('admin.designations.destroy', $designation))->assertSessionHas('success');
        $this->assertModelMissing($designation);
    }

    public function test_names_are_required_unique_and_allow_an_unchanged_update(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('superadmin');
        $designation = Designation::factory()->create();
        $payload = $designation->only(['name_bn', 'name_en']);
        $this->actingAs($user)->post(route('admin.designations.store'), [])->assertSessionHasErrors(['name_bn', 'name_en']);
        $this->post(route('admin.designations.store'), $payload)->assertSessionHasErrors(['name_bn', 'name_en']);
        $this->put(route('admin.designations.update', $designation), $payload)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('designations', 1);
    }

    public function test_starter_seeder_is_repeatable(): void
    {
        $this->seed(DesignationSeeder::class);
        $this->seed(DesignationSeeder::class);
        $this->assertDatabaseCount('designations', 16);
        $this->assertDatabaseHas('designations', ['name_en' => 'Assistant Teacher', 'name_bn' => 'সহকারী শিক্ষক']);
        $this->assertDatabaseHas('designations', ['name_en' => 'Office Support Staff', 'name_bn' => 'অফিস সহায়ক']);
    }
}
