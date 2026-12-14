<?php

namespace Database\Factories;

use App\Models\MembershipType;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MembershipType> */
class MembershipTypeFactory extends Factory
{
    public function definition(): array
    {
        $code = fake()->unique()->lexify('welfare_??????');

        return ['code' => $code, 'name_bn' => 'শিক্ষক কল্যাণ সদস্যপদ '.$code, 'name_en' => 'Teacher Welfare Membership '.$code];
    }
}
