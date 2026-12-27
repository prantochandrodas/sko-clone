<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\MembershipTypeSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class MemberVerificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // memberships.verify is retired in PermissionSeeder (menu hidden). Remove this method when it is brought back.
        $this->markTestSkipped('The memberships.verify permission is retired; see PermissionSeeder.');
    }

    private function admin(): User
    {
        $this->seed([PermissionSeeder::class, MembershipTypeSeeder::class]);
        $user = User::factory()->create(['access_scope' => 'all']);
        $user->assignRole('superadmin');

        return $user;
    }

    public function test_page_needs_the_verify_permission_and_asks_to_select_a_member(): void
    {
        $this->seed(PermissionSeeder::class);
        $url = route('admin.memberships.verification');

        $this->get($url)->assertRedirect(route('login'));
        $user = User::factory()->create(['access_scope' => 'all']);
        $this->actingAs($user)->get($url)->assertForbidden();

        $user->givePermissionTo('memberships.verify');
        $this->get($url)
            ->assertOk()
            ->assertSee('id="vf-member"', false)
            ->assertSee('Select a member and press Search')
            ->assertViewHas('member', null);
    }

    public function test_searching_a_selected_member_shows_the_real_data_of_that_member(): void
    {
        $admin = $this->admin();
        $organization = Organization::factory()->create(['name_bn' => 'বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি', 'name_en' => 'BSTA', 'status' => 'active']);
        $member = Member::factory()->create(['name_bn' => 'ড. আনোয়ার হোসেন', 'name_en' => 'Dr. Anwar Hossain', 'organization_id' => $organization->id, 'member_type' => 'life']);
        $other = Member::factory()->create(['name_bn' => 'অন্য সদস্য', 'name_en' => 'Another Member']);

        $this->actingAs($admin)->get(route('admin.memberships.verification', ['member' => $member->id]))
            ->assertOk()
            ->assertSee('ড. আনোয়ার হোসেন')
            ->assertSee($member->member_code)
            ->assertSee('বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি')
            ->assertDontSee('অন্য সদস্য')
            ->assertViewHas('verificationChecks', fn (array $checks) => count($checks) === 5);

        $this->get(route('admin.memberships.verification', ['member' => 999999]))->assertNotFound();
    }

    public function test_member_options_follow_the_search_text_and_the_filters(): void
    {
        $admin = $this->admin();
        $first = Organization::factory()->create(['status' => 'active']);
        $second = Organization::factory()->create(['status' => 'active']);
        $inFirst = Member::factory()->create(['name_en' => 'Anwar Hossain', 'organization_id' => $first->id, 'member_type' => 'life']);
        $inSecond = Member::factory()->create(['name_en' => 'Anwar Karim', 'organization_id' => $second->id, 'member_type' => 'life']);
        Member::factory()->create(['name_en' => 'Rafiq Islam', 'organization_id' => $first->id, 'member_type' => 'life']);
        $url = route('admin.memberships.verification.members');

        $ids = fn ($response) => collect($response->json('results'))->pluck('id')->all();

        $this->actingAs($admin)->getJson($url.'?q=Anwar')->assertOk()
            ->assertJsonStructure(['results' => [['id', 'text']], 'pagination' => ['more']])
            ->assertJsonPath('pagination.more', false);
        $this->assertEqualsCanonicalizing([$inFirst->id, $inSecond->id], $ids($this->getJson($url.'?q=Anwar')));
        $this->assertSame([$inFirst->id], $ids($this->getJson($url.'?q=Anwar&organization_id='.$first->id)));
        $this->assertSame([$inSecond->id], $ids($this->getJson($url.'?q='.$inSecond->member_code)));
        $this->getJson($url.'?status=invalid')->assertUnprocessable();
    }

    public function test_member_options_need_the_verify_permission(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create(['access_scope' => 'all']);

        $this->actingAs($user)->getJson(route('admin.memberships.verification.members'))->assertForbidden();
        $user->givePermissionTo('memberships.verify');
        $this->getJson(route('admin.memberships.verification.members'))->assertOk();
    }
}
