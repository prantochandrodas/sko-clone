<?php

namespace Database\Seeders;

use App\Models\PublicationsLink;
use Illuminate\Database\Seeder;

class PublicationsLinkSeeder extends Seeder
{
    public function run(): void
    {
        // Row thakle kichu change hobe na, na thakle ekta banabe.
        PublicationsLink::query()->firstOrCreate([], ['link' => null]);
    }
}
