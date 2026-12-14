<?php

namespace Tests\Feature;

use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\User;
use Database\Seeders\OrganizationDesignSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class OrganizationManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['/admin/dashboard/central'])]
    #[TestWith(['/admin/dashboard/organization'])]
    #[TestWith(['/admin/dashboard/analytics'])]
    #[TestWith(['/admin/organizations'])]
    #[TestWith(['/admin/organizations/create'])]
    #[TestWith(['/admin/organizations/activation'])]
    #[TestWith(['/admin/geography/division'])]
    #[TestWith(['/admin/geography/district'])]
    #[TestWith(['/admin/geography/upazila'])]
    #[TestWith(['/admin/units'])]
    #[TestWith(['/admin/units/hierarchy'])]
    public function test_design_pages_require_authorization_and_render_for_superadmin(string $path): void
    {
        $this->get($path)->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->actingAs($user)->get($path)->assertForbidden();
        $this->seed([PermissionSeeder::class, OrganizationDesignSeeder::class]);
        $user->assignRole('superadmin');
        $this->actingAs($user)->get($path)->assertOk()->assertSee('organization.css');
    }

    public function test_organization_can_be_created_edited_and_activated_with_audit_history(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('superadmin');
        $data = ['name_bn' => 'শিক্ষক সমিতি', 'name_en' => 'Teachers Association', 'acronym' => 'TA', 'code' => 'ORG-TEST', 'type' => 'associate', 'show_on_website' => 1];
        $this->actingAs($user)->post(route('admin.organizations.store'), $data)->assertSessionHasNoErrors()->assertRedirect();
        $organization = Organization::where('code', 'ORG-TEST')->firstOrFail();
        $this->assertSame('pending', $organization->status);
        $this->get(route('admin.organizations.show', $organization))->assertOk()->assertSee('Teachers Association');
        $this->get(route('admin.organizations.edit', $organization))->assertOk()->assertSee('Teachers Association');
        $this->put(route('admin.organizations.update', $organization), array_replace($data, ['name_en' => 'Updated name', 'status' => 'active']))->assertSessionHasNoErrors();
        $this->assertSame('pending', $organization->fresh()->status);
        $this->patch(route('admin.organizations.status', $organization), ['status' => 'active', 'reason' => 'Verified'])->assertSessionHasNoErrors();
        $organization->refresh();
        $this->assertSame('active', $organization->status);
        $this->assertSame('Verified', $organization->status_history[0]['reason']);
        $this->assertSame($user->name, $organization->status_history[0]['by']);
    }

    public function test_geography_rejects_wrong_parent_and_deletion_of_linked_records(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('superadmin');
        $division = GeographicArea::factory()->create();
        $district = GeographicArea::factory()->create(['type' => 'district', 'parent_id' => $division->id]);
        $data = ['name_bn' => 'নতুন জেলা', 'name_en' => 'New district', 'code' => 'DIST-NEW', 'parent_id' => $district->id, 'sort_order' => 1, 'status' => 'active'];
        $this->actingAs($user)->post(route('admin.geography.store', 'district'), $data)->assertSessionHasErrors('parent_id');
        $this->post(route('admin.geography.store', 'district'), array_replace($data, ['parent_id' => $division->id]))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('geographic_areas', ['code' => 'DIST-NEW', 'parent_id' => $division->id]);
        $this->delete(route('admin.geography.destroy', ['division', $division]))->assertSessionHasErrors('area');
        $this->assertModelExists($division);
    }

    public function test_parent_mapping_rejects_cross_organization_and_cycles(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('superadmin');
        $central = OrganizationUnit::factory()->create();
        $other = OrganizationUnit::factory()->create();
        $data = ['organization_id' => $central->organization_id, 'name_bn' => 'জেলা ইউনিট', 'name_en' => 'District Unit', 'code' => 'UNIT-TEST', 'level' => 'district', 'sort_order' => 0, 'status' => 'active', 'parent_id' => $other->id];
        $this->actingAs($user)->post(route('admin.units.store'), $data)->assertSessionHasErrors('parent_id');
        $this->post(route('admin.units.store'), array_replace($data, ['parent_id' => $central->id]))->assertSessionHasNoErrors();
        $unit = OrganizationUnit::where('code', 'UNIT-TEST')->firstOrFail();
        $this->put(route('admin.units.update', $unit), array_replace($data, ['parent_id' => $unit->id]))->assertSessionHasErrors('parent_id');
        $this->delete(route('admin.units.destroy', $central))->assertSessionHasErrors('unit');
        $this->assertModelExists($central);
    }

    public function test_write_permissions_cannot_be_obtained_with_view_permission(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('organizations.view', 'web'));
        $organization = Organization::factory()->create();
        $this->actingAs($user)->get(route('admin.organizations.show', $organization))->assertOk();
        $this->post(route('admin.organizations.store'), [])->assertForbidden();
        $this->put(route('admin.organizations.update', $organization), [])->assertForbidden();
        $this->patch(route('admin.organizations.status', $organization), ['status' => 'active'])->assertForbidden();
        $this->delete(route('admin.organizations.destroy', $organization))->assertForbidden();
    }

    public function test_search_filters_and_reference_seeding_preserve_changes(): void
    {
        $this->seed([PermissionSeeder::class, OrganizationDesignSeeder::class]);
        $user = User::factory()->create();
        $user->assignRole('superadmin');
        $organization = Organization::where('acronym', 'BSTA')->firstOrFail();
        $organization->update(['name_en' => 'Edited organization']);
        $this->seed(OrganizationDesignSeeder::class);
        $this->assertSame('Edited organization', $organization->fresh()->name_en);
        $this->actingAs($user)->get(route('admin.organizations.index', ['search' => 'BSTA']))->assertOk()->assertSee('Edited organization')->assertDontSee('Bangladesh Madrasa Teachers');
    }

    public function test_organization_logos_are_replaced_and_removed_from_the_upload_disk(): void
    {
        Storage::fake('uploads');
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('superadmin');
        $organization = Organization::factory()->create(['logo_path' => 'uploads/organizations/logos/old.png']);
        Storage::disk('uploads')->put('organizations/logos/old.png', 'old image');
        $data = ['name_bn' => $organization->name_bn, 'name_en' => $organization->name_en, 'code' => $organization->code, 'acronym' => $organization->acronym, 'type' => 'associate', 'logo' => UploadedFile::fake()->image('logo.png')];

        $this->actingAs($user)->put(route('admin.organizations.update', $organization), $data)->assertSessionHasNoErrors();

        $organization->refresh();
        $newPath = substr($organization->logo_path, 8);
        Storage::disk('uploads')->assertExists($newPath);
        Storage::disk('uploads')->assertMissing('organizations/logos/old.png');
        unset($data['logo']);
        $data['remove_logo'] = 1;

        $this->put(route('admin.organizations.update', $organization), $data)->assertSessionHasNoErrors();

        $this->assertNull($organization->fresh()->logo_path);
        Storage::disk('uploads')->assertMissing($newPath);
    }
}
