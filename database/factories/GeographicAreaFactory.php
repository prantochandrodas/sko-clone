<?php

namespace Database\Factories;

use App\Models\GeographicArea;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<GeographicArea> */
class GeographicAreaFactory extends Factory
{
    public function definition(): array
    {
        return ['name_bn' => fake()->city(), 'name_en' => fake()->city(), 'code' => fake()->unique()->bothify('DIV-#####'), 'type' => 'division', 'status' => 'active', 'sort_order' => 0];
    }
}
