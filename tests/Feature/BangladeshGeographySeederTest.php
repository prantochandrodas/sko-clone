<?php

namespace Tests\Feature;

use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\User;
use Database\Seeders\BangladeshGeographySeeder;
use Database\Seeders\OrganizationUnitSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BangladeshGeographySeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_complete_bilingual_geography_has_valid_parents(): void
    {
        $this->seed(BangladeshGeographySeeder::class);

        $areas = GeographicArea::query()->get()->keyBy('id');
        $this->assertSame(['district' => 64, 'division' => 8, 'metropolitan' => 8, 'upazila' => 495], $areas->countBy('type')->sortKeys()->all());
        $this->assertCount(0, $areas->filter(fn (GeographicArea $area): bool => $area->name_bn === '' || $area->name_en === ''));
        $this->assertCount(0, $areas->filter(function (GeographicArea $area) use ($areas): bool {
            if ($area->type === 'division') {
                return $area->parent_id !== null;
            }
            $expected = $area->type === 'upazila' ? 'district' : 'division';

            return $areas->get($area->parent_id)?->type !== $expected;
        }));
        $this->assertDatabaseHas('geographic_areas', ['name_en' => 'Eidgaon', 'type' => 'upazila']);
        $this->assertDatabaseHas('geographic_areas', ['name_en' => 'Dasar', 'type' => 'upazila']);
        $this->assertDatabaseHas('geographic_areas', ['name_en' => 'Madhyanagar', 'type' => 'upazila']);
    }

    public function test_geography_reseeding_preserves_edits_and_existing_unit_links(): void
    {
        $division = GeographicArea::factory()->create(['code' => 'DIV-DHA', 'name_en' => 'Custom Dhaka', 'status' => 'suspended']);
        $district = GeographicArea::factory()->create(['code' => 'DHA', 'type' => 'district', 'parent_id' => $division->id]);
        $unit = OrganizationUnit::factory()->create(['geographic_area_id' => $district->id]);

        $this->seed(BangladeshGeographySeeder::class);
        $this->seed(BangladeshGeographySeeder::class);

        $this->assertDatabaseCount('geographic_areas', 575);
        $this->assertSame('Custom Dhaka', $division->fresh()->name_en);
        $this->assertSame('suspended', $division->fresh()->status);
        $this->assertSame($district->id, $unit->fresh()->geographic_area_id);
        $savar = GeographicArea::query()->where('code', 'DHA-SAV')->firstOrFail();
        $this->assertSame($district->id, $savar->parent_id);
    }

    public function test_units_are_seeded_for_each_default_organization_with_valid_hierarchy_and_preserved_edits(): void
    {
        $this->seed(OrganizationUnitSeeder::class);
        $organization = Organization::query()->where('code', 'ORG-0001')->firstOrFail();
        $central = OrganizationUnit::query()->where('organization_id', $organization->id)->where('level', 'central')->firstOrFail();
        $central->update(['name_en' => 'Custom central unit', 'status' => 'suspended']);

        $this->seed(OrganizationUnitSeeder::class);

        $this->assertDatabaseCount('organization_units', 2885);
        $this->assertSame('Custom central unit', $central->fresh()->name_en);
        $this->assertSame('suspended', $central->fresh()->status);
        $units = OrganizationUnit::query()->with('area')->get()->keyBy('id');
        $this->assertSame(['central' => 1, 'district' => 64, 'division' => 8, 'metropolitan' => 8, 'unit' => 1, 'upazila' => 495], $units->where('organization_id', $organization->id)->countBy('level')->sortKeys()->all());
        $this->assertCount(0, $units->filter(function (OrganizationUnit $unit) use ($units): bool {
            if ($unit->level === 'central') {
                return $unit->parent_id !== null;
            }
            $parent = $units->get($unit->parent_id);
            $expected = match ($unit->level) {
                'division' => 'central',
                'district', 'metropolitan' => 'division',
                'upazila' => 'district',
                'unit' => 'upazila',
            };

            return $parent?->organization_id !== $unit->organization_id || $parent?->level !== $expected || ($unit->level !== 'unit' && $unit->area?->type !== $unit->level);
        }));
    }

    public function test_existing_units_with_legacy_codes_are_reused_without_losing_links(): void
    {
        $organization = Organization::factory()->create(['code' => 'ORG-0001']);
        $division = GeographicArea::factory()->create(['code' => 'DIV-DHA']);
        $central = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'code' => 'LEGACY-CEN']);
        $divisionUnit = OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'geographic_area_id' => $division->id, 'level' => 'division', 'parent_id' => $central->id, 'code' => 'LEGACY-DHA', 'name_en' => 'Custom division unit']);

        $this->seed(OrganizationUnitSeeder::class);

        $this->assertDatabaseCount('organization_units', 2885);
        $this->assertSame('LEGACY-CEN', $central->fresh()->code);
        $this->assertSame('Custom division unit', $divisionUnit->fresh()->name_en);
        $districtArea = GeographicArea::query()->where('code', 'DHA')->firstOrFail();
        $districtUnit = OrganizationUnit::query()->where('organization_id', $organization->id)->where('geographic_area_id', $districtArea->id)->where('level', 'district')->firstOrFail();
        $this->assertSame($divisionUnit->id, $districtUnit->parent_id);
    }

    public function test_metropolitan_units_can_be_created_filtered_edited_and_deleted_with_permissions(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create()->assignRole('superadmin');
        $division = GeographicArea::factory()->create();
        $metro = GeographicArea::factory()->create(['type' => 'metropolitan', 'parent_id' => $division->id]);
        $parent = OrganizationUnit::factory()->create(['level' => 'division', 'geographic_area_id' => $division->id]);
        OrganizationUnit::factory()->create();
        $data = ['organization_id' => $parent->organization_id, 'geographic_area_id' => $division->id, 'parent_id' => $parent->id, 'name_bn' => 'মহানগর ইউনিট', 'name_en' => 'Metropolitan Unit', 'code' => 'UNIT-METRO', 'level' => 'metropolitan', 'sort_order' => 1, 'status' => 'active'];

        $this->actingAs($user)->post(route('admin.units.store'), $data)->assertSessionHasErrors('geographic_area_id');
        $this->assertDatabaseMissing('organization_units', ['code' => 'UNIT-METRO']);
        $data['geographic_area_id'] = $metro->id;
        $this->post(route('admin.units.store'), $data)->assertRedirect()->assertSessionHasNoErrors();
        $unit = OrganizationUnit::query()->where('code', 'UNIT-METRO')->firstOrFail();
        $this->assertSame($parent->id, $unit->parent_id);
        $this->get(route('admin.units.index', ['organization_id' => $parent->organization_id, 'level' => 'metropolitan']))->assertOk()->assertViewHas('units', fn ($units): bool => $units->total() === 1)->assertViewHas('counts', fn ($counts): bool => $counts->sum() === 1);
        $this->put(route('admin.units.update', $unit), array_replace($data, ['name_en' => 'Updated metropolitan unit']))->assertSessionHasNoErrors();
        $this->assertSame('Updated metropolitan unit', $unit->fresh()->name_en);
        $this->delete(route('admin.units.destroy', $unit))->assertRedirect()->assertSessionHasNoErrors();
        $this->assertModelMissing($unit);
    }
}
