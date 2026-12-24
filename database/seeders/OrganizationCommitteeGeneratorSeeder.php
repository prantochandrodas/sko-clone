<?php

namespace Database\Seeders;

use App\Services\CommitteeGenerator;
use Illuminate\Database\Seeder;

class OrganizationCommitteeGeneratorSeeder extends Seeder
{
    public function run(CommitteeGenerator $generator): void
    {
        $summary = $generator->generateForAllOrganizations();

        $this->command?->info(sprintf(
            'Generated %d committee(s) across %d organization(s) (%d skipped as existing).',
            $summary['created'],
            $summary['organizations'],
            $summary['skipped'],
        ));
    }
}
