<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\MembershipType;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\MembershipTypeSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class MembershipTypeTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['GET', 'index', 'view'])]
    #[TestWith(['GET', 'create', 'create'])]
    #[TestWith(['POST', 'store', 'create'])]
    #[TestWith(['GET', 'edit', 'edit'])]
    #[TestWith(['PUT', 'update', 'edit'])]
    #[TestWith(['DELETE', 'destroy', 'delete'])]
    public function test_each_membership_type_action_requires_its_permission(string $method, string $action, string $permission): void
    {
        $this->seed(PermissionSeeder::class);
        $type = MembershipType::factory()->create();
        $url = route('admin.membership-types.'.$action, in_array($action, ['edit', 'update', 'destroy'], true) ? $type : []);
        $this->call($method, $url)->assertRedirect(route('login'));
        $user = User::factory()->create(['access_scope' => 'all']);
        $this->actingAs($user)->call($method, $url)->assertForbidden();
        $user->givePermissionTo('membership-types.'.$permission);
        $payload = ['code' => $action === 'update' ? $type->code : 'teacher_welfare', 'name_bn' => 'শিক্ষক কল্যাণ সদস্য', 'name_en' => 'Teacher Welfare Member'];
        $this->call($method, $url, $payload)->assertStatus($method === 'GET' ? 200 : 302);
    }

    public function test_catalog_crud_search_and_shared_pagination_work(): void
    {
        $this->seed(PermissionSeeder::class);
        $admin = User::factory()->create(['access_scope' => 'all']);
        $admin->assignRole('superadmin');
        $payload = ['code' => 'teacher_welfare', 'name_bn' => 'শিক্ষক কল্যাণ সদস্য', 'name_en' => 'Teacher Welfare'];
        $this->actingAs($admin)->post(route('admin.membership-types.store'), $payload)->assertSessionHasNoErrors()->assertRedirect(route('admin.membership-types.index'));
        $type = MembershipType::firstOrFail();
        $this->get(route('admin.membership-types.index', ['search' => 'welfare', 'per_page' => 10]))->assertOk()->assertSee('Teacher Welfare')->assertSee('app-pagination')->assertSee(route('admin.membership-types.edit', $type));
        $this->get(route('admin.membership-types.edit', $type))->assertOk()->assertSee('readonly');
        $this->put(route('admin.membership-types.update', $type), [...$payload, 'name_en' => 'Educational Staff Welfare'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('membership_types', ['code' => 'teacher_welfare', 'name_en' => 'Educational Staff Welfare']);
        $this->put(route('admin.membership-types.update', $type), [...$payload, 'code' => 'changed'])->assertSessionHasErrors('code');
        $this->post(route('admin.membership-types.store'), $payload)->assertSessionHasErrors(['code', 'name_bn']);
        $this->delete(route('admin.membership-types.destroy', $type))->assertSessionHas('success');
        $this->assertModelMissing($type);
    }

    public function test_custom_type_is_used_by_member_forms_filters_and_localized_profiles(): void
    {
        $this->seed([PermissionSeeder::class, MembershipTypeSeeder::class]);
        $admin = User::factory()->create(['access_scope' => 'all']);
        $admin->assignRole('superadmin');
        $type = MembershipType::factory()->create(['code' => 'teacher_welfare', 'name_bn' => 'শিক্ষক কল্যাণ সদস্য', 'name_en' => 'Teacher Welfare Member']);
        $organization = Organization::factory()->create(['status' => 'active']);
        $this->actingAs($admin)->get(route('admin.member.create'))->assertOk()->assertSee('value="teacher_welfare"', false);
        $this->post(route('admin.member.store'), ['name_bn' => 'নমুনা শিক্ষক', 'name_en' => 'Sample Teacher', 'memberships' => [['organization_id' => $organization->id, 'member_type' => 'teacher_welfare']]])->assertSessionHasNoErrors();
        $member = Member::firstOrFail();
        $this->get(route('admin.members.index', ['member_type' => 'teacher_welfare']))->assertOk()->assertViewHas('members', fn ($rows) => $rows->total() === 1);
        $this->get(route('admin.members.edit', $member))->assertOk()->assertSee('teacher_welfare');
        $type->update(['name_bn' => 'শিক্ষক কর্মচারী কল্যাণ সদস্য', 'name_en' => 'Teacher Employee Welfare Member']);
        $this->get(route('admin.members.show', $member))->assertOk()->assertSee('শিক্ষক কর্মচারী কল্যাণ সদস্য');
        $this->assertDatabaseHas('member_organization', ['member_id' => $member->id, 'member_type' => 'teacher_welfare']);
        $this->delete(route('admin.membership-types.destroy', $type))->assertSessionHasErrors('member');
        $this->assertModelExists($type);
    }

    public function test_secondary_membership_types_cannot_be_deleted_and_seeding_preserves_edits(): void
    {
        $this->seed([PermissionSeeder::class, MembershipTypeSeeder::class]);
        $admin = User::factory()->create(['access_scope' => 'all']);
        $admin->assignRole('superadmin');
        $type = MembershipType::where('code', 'life')->firstOrFail();
        $type->update(['name_bn' => 'আজীবন শিক্ষক সদস্য', 'name_en' => 'Lifetime Teacher Member']);
        $member = Member::factory()->create();
        $organization = Organization::factory()->create();
        $member->organizations()->attach($organization, ['member_type' => 'life']);
        $this->actingAs($admin)->delete(route('admin.membership-types.destroy', $type))->assertSessionHasErrors('member');
        $this->seed(MembershipTypeSeeder::class);
        $this->assertDatabaseCount('membership_types', 4);
        $this->assertSame('Lifetime Teacher Member',$type->fresh()->name_en);
    }
}
