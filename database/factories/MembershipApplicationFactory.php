<?php

namespace Database\Factories;

use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MembershipApplication> */
class MembershipApplicationFactory extends Factory
{
    public function definition(): array
    {
        return ['member_id' => Member::factory()->state(['organization_id' => null]), 'organization_id' => Organization::factory()->state(['status' => 'active']), 'member_type' => 'general', 'application_status' => 'pending'];
    }
}
