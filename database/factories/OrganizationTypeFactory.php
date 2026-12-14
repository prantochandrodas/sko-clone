<?php

namespace Database\Factories;

use App\Models\OrganizationType;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrganizationType> */
class OrganizationTypeFactory extends Factory
{
    public function definition(): array
    {
        return ['code' => fake()->unique()->slug(2), 'name_bn' => fake()->words(2, true), 'name_en' => fake()->words(2, true)];
    }
}
