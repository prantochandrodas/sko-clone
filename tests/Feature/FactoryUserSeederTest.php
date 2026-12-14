<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\FactoryUserSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FactoryUserSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_fifty_factory_users_have_roles_and_geography_and_unit_access(): void
    {
        $this->seed(FactoryUserSeeder::class);

        $users = User::query()->where('username', 'like', 'factory_user_%')->with(['roles', 'assignedOrganizations', 'assignedAreas', 'assignedUnits'])->get();
        $this->assertCount(50, $users);
        $this->assertCount(0, $users->filter(fn (User $user): bool => $user->roles->isEmpty() || $user->assignedOrganizations->isEmpty() || $user->assignedUnits->count() < 2 || $user->assignedAreas->pluck('type')->unique()->count() !== 4));
        $this->assertCount(0, $users->filter(fn (User $user): bool => $user->access_scope !== 'selected' || $user->hasRole('superadmin') || ! $user->can('units.view')));
        $this->assertTrue($users->contains(fn (User $user): bool => $user->assignedOrganizations->count() === 1));
        $this->assertTrue($users->contains(fn (User $user): bool => $user->assignedOrganizations->count() === 2));
        $this->assertTrue(Hash::check('password', $users->first()->password));
        $this->assertCount(0, $users->filter(fn (User $user): bool => $user->assignedUnits->contains(fn ($unit): bool => ! $user->assignedOrganizations->contains('id', $unit->organization_id) || ! $user->assignedAreas->contains('id', $unit->geographic_area_id))));
    }

    public function test_reseeding_does_not_duplicate_users_or_replace_their_edits(): void
    {
        $this->seed(FactoryUserSeeder::class);
        $user = User::query()->where('username', 'factory_user_001')->firstOrFail();
        $user->update(['name' => 'Edited factory account', 'status' => 'suspended']);
        $user->assignedUnits()->detach();

        $this->seed(FactoryUserSeeder::class);

        $this->assertDatabaseCount('users', 50);
        $this->assertSame('Edited factory account', $user->fresh()->name);
        $this->assertSame('suspended', $user->fresh()->status);
        $this->assertCount(0, $user->fresh()->assignedUnits);
    }
}
