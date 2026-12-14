<?php

namespace Database\Factories;

use App\Models\Profession;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Profession> */
class ProfessionFactory extends Factory
{
    public function definition(): array
    {
        return ['name_bn' => fake()->unique()->jobTitle(), 'name_en' => fake()->unique()->jobTitle()];
    }
}
