<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class OrganizationDesignSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(OrganizationUnitSeeder::class);
    }
}
