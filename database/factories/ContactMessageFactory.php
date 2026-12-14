<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ContactMessageFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => 'Farhana Akter', 'phone' => '01700000001', 'email' => fake()->unique()->userName().'@example.test', 'subject_bn' => 'সদস্য সহায়তা', 'subject_en' => 'Member support', 'message' => 'I am a teacher in Dhaka and would like information about membership and welfare support.'];
    }
}
