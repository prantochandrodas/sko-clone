<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'username' => fake()->unique()->userName(),
            'user_code' => 'SKO-'.fake()->unique()->numerify('######'),
            'phone' => fake()->unique()->numerify('017########'),
            'status' => 'active',
            'change_password' => true,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /** @param list<int> $organizations
     * @param  list<int>  $areas
     * @param  list<int>  $units
     */
    public function withAccess(array $organizations = [], array $areas = [], array $units = []): static
    {
        return $this->state(['access_scope' => 'selected'])->afterCreating(function (User $user) use ($organizations, $areas, $units): void {
            $user->assignedOrganizations()->sync($organizations);
            $user->assignedAreas()->sync($areas);
            $user->assignedUnits()->sync($units);
        });
    }

    public function withRole(string $role): static
    {
        return $this->afterCreating(function (User $user) use ($role): void {
            $user->assignRole($role);
            if ($role === 'superadmin') {
                $user->update(['access_scope' => 'all']);
                $user->assignedOrganizations()->detach();
                $user->assignedAreas()->detach();
                $user->assignedUnits()->detach();
            }
        });
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
