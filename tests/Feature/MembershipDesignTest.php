<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\MemberController;
use App\Models\Designation;
use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\Organization;
use App\Models\Profession;
use App\Models\User;
use Database\Seeders\DesignationSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\ProfessionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class MembershipDesignTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_all_reference_screens_require_permission_and_render_their_design(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create();
        $organization = Organization::factory()->create(['status' => 'active']);
        Member::factory()->create(['organization_id' => $organization->id]);
        foreach (MemberController::SCREENS as $screen => $definition) {
            $url = route('admin.'.$definition['route'], str_contains($definition['path'], '{person}') ? ['person' => 1] : []);
            $this->get($url)->assertRedirect(route('login'));
            $this->actingAs($user)->get($url)->assertForbidden();
            $user->givePermissionTo($definition['permission']);
            $this->get($url)->assertOk()->assertSee('data-design-reference="'.$definition['image'].'"', false)->assertSee('membership-design.css');
            $user->revokePermissionTo($definition['permission']);
            auth()->forgetGuards();
        }
    }

    public function test_directory_filters_and_csv_export_use_the_same_sample_records(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create();
        $user->givePermissionTo('persons.view');
        $this->actingAs($user)->get(route('admin.member.index', ['search' => 'person3@example.test']))
            ->assertOk()->assertViewHas('rows', fn ($rows) => $rows->total() === 1 && $rows->first()['id'] === 3);
        $response = $this->get(route('admin.member.index', ['search' => 'person3@example.test', 'format' => 'csv']));
        $response->assertOk()->assertDownload('membership-preview.csv');
        $this->assertStringContainsString('person3@example.test', $response->streamedContent());
        $this->assertStringNotContainsString('person1@example.test', $response->streamedContent());
        $this->get(route('admin.member.show', 99))->assertNotFound();
    }

    public function test_person_preview_validates_without_creating_records(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create();
        $user->givePermissionTo('persons.create');
        $url = route('admin.member-design.person-create.preview');
        $this->actingAs($user)->from(route('admin.member.create'))->post($url, ['operation' => 'save'])->assertSessionHasErrors(['name_bn', 'name_en']);
        $this->post($url, ['operation' => 'save', 'name_bn' => 'নমুনা ব্যক্তি', 'name_en' => 'Sample Person'])->assertRedirect(route('admin.member.create'))->assertSessionHasNoErrors()->assertSessionHas('info');
        $this->assertDatabaseCount('users', 1);
        $user->revokePermissionTo('persons.create');
        $this->post($url, ['name_bn' => 'নমুনা', 'name_en' => 'Sample'])->assertForbidden();
    }

    public function test_member_geography_options_and_validation_use_active_areas_of_the_correct_type(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create(['access_scope' => 'all']);
        $user->givePermissionTo('persons.create');
        $division = GeographicArea::factory()->create();
        $district = GeographicArea::factory()->create(['type' => 'district', 'parent_id' => $division->id]);
        $inactive = GeographicArea::factory()->create(['status' => 'inactive']);
        $otherDivision = GeographicArea::factory()->create();
        $upazila = GeographicArea::factory()->create(['type' => 'upazila', 'parent_id' => $district->id]);
        $metropolitan = GeographicArea::factory()->create(['type' => 'metropolitan', 'parent_id' => $division->id]);
        $this->actingAs($user)->get(route('admin.member.create'))->assertOk()
            ->assertSee('name="division_id"', false)->assertSee('name="district_id"', false)
            ->assertSee('name="upazila_id"', false)->assertSee('name="metropolitan_id"', false)
            ->assertViewHas('geographicAreas', fn ($areas) => $areas->get('division')->contains('id', $division->id) && ! $areas->get('division')->contains('id', $inactive->id));
        $payload = ['operation' => 'save', 'name_bn' => 'নমুনা', 'name_en' => 'Sample', 'division_id' => $division->id, 'district_id' => $district->id, 'upazila_id' => $upazila->id, 'metropolitan_id' => $metropolitan->id];
        $url = route('admin.member-design.person-create.preview');
        $this->from(route('admin.member.create'))->post($url, $payload)->assertSessionHasNoErrors()->assertSessionHasInput('division_id', $division->id);
        $this->post($url, [...$payload, 'division_id' => $district->id])->assertSessionHasErrors('division_id');
        $this->post($url, [...$payload, 'division_id' => $inactive->id])->assertSessionHasErrors('division_id');
        $this->post($url, [...$payload, 'division_id' => $otherDivision->id])->assertSessionHasErrors(['district_id', 'metropolitan_id']);
        $this->post($url, [...$payload, 'district_id' => null])->assertSessionHasErrors('upazila_id');
    }

    public function test_member_form_uses_profession_and_designation_catalogs(): void
    {
        $this->seed([PermissionSeeder::class, ProfessionSeeder::class, DesignationSeeder::class]);
        $user = User::factory()->create();
        $user->givePermissionTo('persons.create');
        $profession = Profession::where('name_en', 'Teacher')->firstOrFail();
        $designation = Designation::where('name_en', 'Assistant Teacher')->firstOrFail();
        $this->actingAs($user)->get(route('admin.member.create'))->assertOk()
            ->assertSee('name="profession_id"', false)->assertSee('name="designation_id"', false)
            ->assertViewHas('professions', fn ($rows) => $rows->contains($profession))
            ->assertViewHas('designations', fn ($rows) => $rows->contains($designation));
        $url = route('admin.member-design.person-create.preview');
        $payload = ['operation' => 'save', 'name_bn' => 'নমুনা শিক্ষক', 'name_en' => 'Sample Teacher', 'profession_id' => $profession->id, 'designation_id' => $designation->id];
        $this->from(route('admin.member.create'))->post($url, $payload)->assertSessionHasNoErrors()
            ->assertSessionHasInput('profession_id', $profession->id)->assertSessionHasInput('designation_id', $designation->id);
        $this->post($url, [...$payload, 'profession_id' => 99999, 'designation_id' => 99999])->assertSessionHasErrors(['profession_id', 'designation_id']);
    }
}
