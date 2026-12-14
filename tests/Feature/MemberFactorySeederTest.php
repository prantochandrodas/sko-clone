<?php

namespace Tests\Feature;

use App\Models\Member;
use Database\Seeders\MemberSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class MemberFactorySeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_factory_produces_bangladesh_based_personal_and_education_information(): void
    {
        $member = Member::factory()->make();
        $this->assertMatchesRegularExpression('/[\x{0980}-\x{09FF}]/u', $member->name_bn);
        $this->assertMatchesRegularExpression('/^01[3-9][0-9]{8}$/', $member->phone);
        $this->assertSame($member->phone, $member->whatsapp);
        $this->assertMatchesRegularExpression('/^[0-9]{13}$/', $member->nid);
        $this->assertStringEndsWith('@example.test', $member->email);
        $this->assertStringContainsString('বাংলাদেশ', $member->address);
        $this->assertStringContainsString('বাংলাদেশ', $member->permanent_address);
        $this->assertStringContainsString('টিচার্স ট্রেনিং কলেজ', $member->institution);
        $this->assertStringContainsString('বিদ্যালয়', $member->workplace);
        $this->assertTrue($member->birth_date->age >= 25);
        $this->assertNotEmpty($member->father_name);
        $this->assertNotEmpty($member->mother_name);
    }

    public function test_seeder_creates_fifty_complete_profiles_with_matching_geography_and_preserves_edits(): void
    {
        $custom = Member::factory()->create(['email' => 'custom.teacher@example.test']);
        Model::withoutEvents(fn () => $this->seed(MemberSeeder::class));
        $members = Member::where('email', 'like', 'factory_member_%@sko.test')
            ->with(['division', 'district', 'upazila', 'metropolitan', 'profession', 'designation', 'organization'])->get();
        $this->assertCount(50, $members);
        $this->assertSame(50, $members->pluck('member_code')->unique()->count());
        $this->assertSame(50, $members->pluck('nid')->unique()->count());
        $this->assertSame(8, $members->pluck('division_id')->unique()->count());
        foreach ($members as $member) {
            $this->assertMatchesRegularExpression('/^SKO-M-[0-9]{6}$/', $member->member_code);
            $this->assertSame($member->division_id, $member->district->parent_id);
            $this->assertSame($member->district_id, $member->upazila->parent_id);
            if ($member->metropolitan) {
                $this->assertSame($member->division_id, $member->metropolitan->parent_id);
            }
            $this->assertNotNull($member->profession);
            $this->assertNotNull($member->designation);
            $this->assertNotNull($member->organization);
            $this->assertStringContainsString($member->upazila->name_bn, $member->address);
            $this->assertStringContainsString($member->district->name_bn, $member->workplace);
            $this->assertNotEmpty($member->qualification);
            $this->assertNotEmpty($member->work_experience);
        }
        $first = $members->first();
        $code = $first->member_code;
        $first->update(['workplace' => 'সম্পাদিত বিদ্যালয়']);
        $this->seed(MemberSeeder::class);
        $this->assertDatabaseCount('members', 51);
        $this->assertModelExists($custom);
        $this->assertSame($code, $first->fresh()->member_code);
        $this->assertSame('সম্পাদিত বিদ্যালয়', $first->fresh()->workplace);
    }
}
