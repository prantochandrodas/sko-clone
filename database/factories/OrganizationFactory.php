<?php

namespace Database\Factories;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Organization> */
class OrganizationFactory extends Factory
{
    public function definition(): array
    {
        return ['name_bn' => fake()->company(), 'name_en' => fake()->company(), 'acronym' => strtoupper(fake()->lexify('????')), 'code' => fake()->unique()->bothify('ORG-#####'), 'status' => 'active'];
    }
}
