<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_profile_fields_are_persisted_with_expected_casts(): void
    {
        $user = User::factory()->create([
            'name_bn' => 'মোঃ আব্দুল করিম',
            'gender' => 'পুরুষ',
            'birth_date' => '1990-01-15',
            'blood_group' => 'O+',
            'nid' => '1234567890',
            'designation' => 'সহকারী শিক্ষক',
            'address' => 'সাভার, ঢাকা',
            'photo_path' => 'uploads/users/photos/portrait.png',
            'organization' => 'BSTA',
            'unit_level' => 'জেলা',
            'unit_name' => 'Dhaka',
            'access_scope' => 'নিজ ইউনিট',
            'status' => 'pending',
            'change_password' => true,
            'last_login_at' => '2026-11-16 08:00:00',
        ]);

        $saved = $user->fresh();

        $this->assertSame('মোঃ আব্দুল করিম', $saved->name_bn);
        $this->assertSame('1990-01-15', $saved->birth_date->toDateString());
        $this->assertSame('O+', $saved->blood_group);
        $this->assertSame('1234567890', $saved->nid);
        $this->assertSame('সহকারী শিক্ষক', $saved->designation);
        $this->assertSame('সাভার, ঢাকা', $saved->address);
        $this->assertSame('uploads/users/photos/portrait.png', $saved->photo_path);
        $this->assertSame('BSTA', $saved->organization);
        $this->assertSame('জেলা', $saved->unit_level);
        $this->assertSame('Dhaka', $saved->unit_name);
        $this->assertSame('নিজ ইউনিট', $saved->access_scope);
        $this->assertSame('pending', $saved->status);
        $this->assertTrue($saved->change_password);
        $this->assertSame('2026-11-16 08:00:00', $saved->last_login_at->format('Y-m-d H:i:s'));
        $this->assertTrue(Hash::check('password', $saved->password));
        $this->assertNotSame('1234567890', DB::table('users')->where('id', $user->id)->value('nid'));
        $this->assertArrayNotHasKey('nid', $saved->toArray());
        $this->assertArrayNotHasKey('password', $saved->toArray());
    }

    public function test_existing_style_users_can_be_created_without_profile_fields(): void
    {
        $user = User::create(['name' => 'Existing User', 'email' => 'existing@example.test', 'password' => 'a-secure-password']);

        $saved = $user->fresh();

        $this->assertNull($saved->username);
        $this->assertNull($saved->birth_date);
        $this->assertSame('active', $saved->status);
        $this->assertTrue($saved->change_password);
    }
}
