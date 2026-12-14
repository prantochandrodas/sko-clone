<?php

namespace Database\Factories;

use App\Models\Organization;
use App\Models\OrganizationUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrganizationUnit> */
class OrganizationUnitFactory extends Factory
{
    public function definition(): array
    {
        return ['organization_id' => Organization::factory(), 'name_bn' => fake()->city(), 'name_en' => fake()->city(), 'code' => fake()->unique()->bothify('UNIT-#####'), 'level' => 'central', 'status' => 'active', 'sort_order' => 0];
    }
}
