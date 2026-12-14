<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $superadmin = [
            'name' => 'Super Admin',
            'email' => 'superadmin@sko.test',
            'name_bn' => 'সুপার অ্যাডমিন',
            'username' => 'superadmin',
            'password' => '12345',
            'organization' => 'SKO (Central)',
            'unit_level' => 'কেন্দ্রীয়',
            'unit_name' => 'Central',
            'access_scope' => 'all',
            'status' => 'active',
            'change_password' => true,
        ];

        DB::transaction(function () use ($superadmin): void {
            $user = User::query()->updateOrCreate(['email' => $superadmin['email']], $superadmin);

            if ($user->email_verified_at === null) {
                $user->email_verified_at = now();
            }

            if ($user->user_code === null) {
                $user->user_code = 'SKO-'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT);
            }

            $user->save();
            $user->assignRole('superadmin');
        });
    }
}
