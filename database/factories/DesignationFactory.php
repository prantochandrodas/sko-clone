<?php

namespace Database\Factories;

use App\Models\Designation;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Designation> */
class DesignationFactory extends Factory
{
    public function definition(): array
    {
        return ['name_bn' => fake()->unique()->jobTitle(), 'name_en' => fake()->unique()->jobTitle()];
    }
}
