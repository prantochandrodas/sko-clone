<?php

namespace Tests\Feature;

use App\Models\Profession;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\ProfessionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ProfessionTest extends TestCase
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
        $profession = Profession::factory()->create();
        $url = route('admin.professions.'.$action, in_array($action, ['edit', 'update', 'destroy'], true) ? $profession : []);
        $this->call($method, $url)->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->actingAs($user)->call($method, $url)->assertForbidden();
        $user->givePermissionTo('professions.'.$permission);
        $this->call($method, $url, ['name_bn' => 'শিক্ষক', 'name_en' => 'Teacher'])->assertStatus($method === 'GET' ? 200 : 302);
    }

    public function test_admin_can_create_search_update_and_delete_designations(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('superadmin');
        $this->actingAs($user)->post(route('admin.professions.store'), ['name_bn' => 'শিক্ষক', 'name_en' => 'Teacher'])->assertRedirect(route('admin.professions.index'))->assertSessionHasNoErrors();
        $profession = Profession::firstOrFail();
        $this->get(route('admin.professions.index', ['search' => 'Teacher']))->assertOk()->assertSee('Teacher')->assertSee(route('admin.professions.create'));
        $this->get(route('admin.professions.index', ['search' => 'Unmatched']))->assertViewHas('professions', fn ($rows) => $rows->total() === 0);
        $this->put(route('admin.professions.update', $profession), ['name_bn' => 'অধ্যাপক', 'name_en' => 'Professor'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('professions', ['id' => $profession->id, 'name_en' => 'Professor']);
        $this->delete(route('admin.professions.destroy', $profession))->assertSessionHas('success');
        $this->assertModelMissing($profession);
    }

    public function test_names_are_required_unique_and_allow_an_unchanged_update(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('superadmin');
        $profession = Profession::factory()->create();
        $payload = $profession->only(['name_bn', 'name_en']);
        $this->actingAs($user)->post(route('admin.professions.store'), [])->assertSessionHasErrors(['name_bn', 'name_en']);
        $this->post(route('admin.professions.store'), $payload)->assertSessionHasErrors(['name_bn', 'name_en']);
        $this->put(route('admin.professions.update', $profession), $payload)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('professions', 1);
    }

    public function test_starter_seeder_is_repeatable(): void
    {
        Profession::factory()->create(['name_en' => 'Doctor', 'name_bn' => 'চিকিৎসক']);
        $custom = Profession::factory()->create(['name_en' => 'Retired Teacher', 'name_bn' => 'অবসরপ্রাপ্ত শিক্ষক']);
        $this->seed(ProfessionSeeder::class);
        $this->seed(ProfessionSeeder::class);
        $this->assertModelExists($custom);
        $this->assertDatabaseMissing('professions', ['name_en' => 'Doctor']);
        $this->assertDatabaseHas('professions', ['name_en' => 'Educational Institution Employee', 'name_bn' => 'শিক্ষাপ্রতিষ্ঠানের কর্মচারী']);
        $this->assertDatabaseCount('professions', 5);
    }
}
