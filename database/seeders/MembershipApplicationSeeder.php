<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipApplicationSeeder extends Seeder
{
    public function run(): void
    {
        Member::withoutGlobalScope('user-access')->whereNotNull('organization_id')->select(['id', 'organization_id', 'member_type', 'status', 'created_at'])->chunkById(200, function (Collection $members): void {
            foreach ($members as $member) {
                DB::table('member_organization')->insertOrIgnore([
                    'member_id' => $member->id, 'organization_id' => $member->organization_id, 'member_type' => $member->member_type,
                    'application_status' => $member->status === 'active' ? 'approved' : 'pending',
                    'created_at' => $member->created_at ?? now(), 'updated_at' => now(),
                ]);
            }
        });
        Member::withoutGlobalScope('user-access')->whereNotNull('user_id')->whereIn('status', ['pending', 'correction'])
            ->chunkById(200, function (Collection $members): void {
                foreach ($members as $member) {
                    $member->syncApplicationStatus();
                }
            });
    }
}
