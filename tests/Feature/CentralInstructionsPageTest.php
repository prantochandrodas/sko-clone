<?php

namespace Tests\Feature;

use App\Models\CentralInstruction;
use App\Models\CentralInstructionCategory;
use App\Models\Organization;
use App\Models\User;
use App\Models\WebsiteItem;
use Database\Seeders\CentralInstructionCategorySeeder;
use Database\Seeders\CentralInstructionSeeder;
use Database\Seeders\OrganizationSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CentralInstructionsPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function editor(): User
    {
        $user = User::factory()->create();

        foreach (['central-instructions', 'central-instruction-categories', 'website'] as $module) {
            foreach (['view', 'create', 'edit', 'delete'] as $action) {
                $user->givePermissionTo(Permission::findOrCreate($module.'.'.$action, 'web'));
            }
        }
        $user->givePermissionTo(Permission::findOrCreate(WebsiteItem::viewPermission('central-inst'), 'web'));

        return $user;
    }

    public function test_central_instructions_page_renders_cleanly_when_empty(): void
    {
        $this->seed(TranslationSeeder::class);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.central-instructions'))
            ->assertOk()
            ->assertSee('Central Instructions')
            ->assertSee('No instructions found');
    }

    public function test_central_instructions_renders_bilingual_content_php_filters_and_pagination(): void
    {
        $this->seed([
            CentralInstructionCategorySeeder::class,
            CentralInstructionSeeder::class,
            TranslationSeeder::class,
        ]);

        $policyCategory = CentralInstructionCategory::where('name_en', 'Policy')->firstOrFail();

        CentralInstruction::create([
            'central_instruction_category_id' => $policyCategory->id,
            'target_scope' => 'central',
            'title_bn' => 'অপ্রকাশিত খসড়া নির্দেশনা',
            'title_en' => 'Hidden Draft Instruction',
            'reference_no' => 'SKO/Dir-999/2026',
            'issued_date' => '2026-11-01',
            'instruction_status' => 'active',
            'is_important' => false,
            'is_new' => false,
            'sort_order' => 99,
            'is_active' => false,
        ]);

        CentralInstruction::create([
            'central_instruction_category_id' => $policyCategory->id,
            'target_scope' => 'district',
            'title_bn' => 'অতিরিক্ত জেলা পর্যায়ের নির্দেশনা ২০২৬',
            'title_en' => 'Extra District Instruction 2026',
            'reference_no' => 'SKO/Dir-049/2026',
            'issued_date' => '2026-11-12',
            'instruction_status' => 'active',
            'is_important' => false,
            'is_new' => true,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.central-instructions', ['per_page' => 10]))
            ->assertOk()
            ->assertViewHas('instructions', fn ($rows): bool => $rows->perPage() === 10 && $rows->total() === 11)
            ->assertSee('class="app-pagination"', false)
            ->assertSee('Central Annual Action Plan 2026 (Revised)')
            ->assertSee('Guideline Package')
            ->assertDontSee('Hidden Draft Instruction');

        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.central-instructions', [
                'category' => $policyCategory->id,
                'target' => 'district',
                'year' => 2026,
                'status' => 'active',
                'search' => 'SKO/Dir-049',
            ]))
            ->assertOk()
            ->assertViewHas('instructions', fn ($rows): bool => $rows->count() === 1 && $rows->first()->reference_no === 'SKO/Dir-049/2026')
            ->assertSee('অতিরিক্ত জেলা পর্যায়ের নির্দেশনা ২০২৬')
            ->assertDontSee('SKO/Dir-045/2026');

        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.central-instructions', ['status' => 'cancelled']))
            ->assertOk()
            ->assertSee('SKO/Dir-039/2025')
            ->assertSee('বাতিল');

        $first = CentralInstruction::published()->orderByDesc('issued_date')->firstOrFail();

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.central-instructions.show', $first))
            ->assertOk()
            ->assertSee($first->title_en)
            ->assertSee($first->reference_no);
    }

    public function test_admin_can_manage_central_instruction_categories_and_instructions_with_pdf(): void
    {
        Storage::fake('uploads');
        $editor = $this->editor();

        $this->actingAs($editor)
            ->post(route('admin.central-instruction-categories.store'), [
                'name_bn' => 'জরুরি প্রজ্ঞাপন',
                'name_en' => 'Urgent Circular',
                'badge_bn' => 'জরুরি',
                'badge_en' => 'Urgent',
                'badge_class' => 'bg-red',
                'icon' => 'solid:fa-bullhorn',
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.central-instruction-categories.index'));

        $category = CentralInstructionCategory::where('name_en', 'Urgent Circular')->firstOrFail();
        $this->assertSame('fa-solid fa-bullhorn', $category->icon);

        $pdf = UploadedFile::fake()->create('directive.pdf', 120, 'application/pdf');

        $this->actingAs($editor)
            ->post(route('admin.central-instructions.store'), [
                'central_instruction_category_id' => $category->id,
                'target_scope' => 'central',
                'title_bn' => 'শিক্ষক-কর্মচারী জরুরি নির্দেশনা ২০২৬',
                'title_en' => 'Teacher Employee Urgent Instruction 2026',
                'reference_no' => 'SKO/Dir-900/2026',
                'description_bn' => '<p>জরুরি বিবরণ</p>',
                'description_en' => '<p>Urgent details</p>',
                'file' => $pdf,
                'issued_date' => '2026-12-01',
                'instruction_status' => 'active',
                'is_important' => 1,
                'is_new' => 1,
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.central-instructions.index'));

        $instruction = CentralInstruction::where('reference_no', 'SKO/Dir-900/2026')->firstOrFail();
        $this->assertNotNull($instruction->file_path);
        Storage::disk('uploads')->assertExists(substr($instruction->file_path, 8));

        $oldPath = $instruction->file_path;

        $this->actingAs($editor)
            ->put(route('admin.central-instructions.update', $instruction), [
                'central_instruction_category_id' => $category->id,
                'target_scope' => 'associate',
                'title_bn' => 'সংশোধিত জরুরি নির্দেশনা ২০২৬',
                'title_en' => 'Revised Urgent Instruction 2026',
                'reference_no' => 'SKO/Dir-900/2026',
                'issued_date' => '2026-12-01',
                'instruction_status' => 'cancelled',
                'is_important' => 0,
                'is_new' => 0,
                'sort_order' => 2,
                'is_active' => 1,
                'remove_file' => 1,
            ])
            ->assertRedirect(route('admin.central-instructions.index'));

        Storage::disk('uploads')->assertMissing(substr($oldPath, 8));
        $this->assertNull($instruction->fresh()->file_path);
        $this->assertSame('cancelled', $instruction->fresh()->instruction_status);

        $this->actingAs($editor)
            ->delete(route('admin.central-instructions.destroy', $instruction))
            ->assertRedirect(route('admin.central-instructions.index'));

        $this->assertDatabaseMissing('central_instructions', ['id' => $instruction->id]);

        $this->actingAs($editor)
            ->delete(route('admin.central-instruction-categories.destroy', $category))
            ->assertRedirect(route('admin.central-instruction-categories.index'));

        $this->assertDatabaseMissing('central_instruction_categories', ['id' => $category->id]);
    }

    public function test_admin_can_manage_central_instructions_package_website_item(): void
    {
        Storage::fake('uploads');
        $editor = $this->editor();
        $packagePdf = UploadedFile::fake()->create('package.pdf', 256, 'application/pdf');

        $this->actingAs($editor)
            ->post(route('admin.website-items.store'), [
                'type' => 'central-inst',
                'title_bn' => 'কেন্দ্রীয় নির্দেশিকা প্যাকেজ',
                'title_en' => 'Central Guideline Package',
                'subtitle_bn' => 'সকল নির্দেশনার সমন্বিত পিডিএফ',
                'subtitle_en' => 'Consolidated PDF of all instructions',
                'settings' => ['group' => 'package'],
                'document' => $packagePdf,
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.website-items.index', ['type' => 'central-inst']));

        $package = WebsiteItem::where('type', 'central-inst')->firstOrFail();
        $this->assertStringStartsWith('/uploads/website/documents/', $package->link);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.central-instructions'))
            ->assertOk()
            ->assertSee('Central Guideline Package')
            ->assertSee($package->link, false);

        $this->actingAs($editor)
            ->get(route('admin.website-items.index', ['type' => 'central-inst']))
            ->assertOk()
            ->assertSee(route('admin.central-instructions.index'), false)
            ->assertSee(route('admin.central-instruction-categories.index'), false)
            ->assertSee(route('admin.central-instructions.create'), false);
    }

    public function test_unauthorized_user_cannot_access_central_instructions_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.central-instructions.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('admin.central-instruction-categories.index'))
            ->assertForbidden();
    }

    public function test_central_instructions_can_filter_by_organization(): void
    {
        $this->seed([
            OrganizationSeeder::class,
            CentralInstructionCategorySeeder::class,
            TranslationSeeder::class,
        ]);

        $category = CentralInstructionCategory::firstOrFail();
        $bta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BTA')->firstOrFail();
        $bsta = Organization::withoutGlobalScope('user-access')->where('acronym', 'BSTA')->firstOrFail();

        CentralInstruction::create([
            'central_instruction_category_id' => $category->id,
            'organization_id' => $bta->id,
            'target_scope' => 'associate',
            'title_bn' => 'বিটিএ নির্দেশনা ২০২৬',
            'title_en' => 'BTA Instruction 2026',
            'reference_no' => 'BTA/DIR/2026/01',
            'issued_date' => '2026-11-15',
            'instruction_status' => 'active',
            'is_important' => false,
            'is_new' => true,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        CentralInstruction::create([
            'central_instruction_category_id' => $category->id,
            'organization_id' => $bsta->id,
            'target_scope' => 'associate',
            'title_bn' => 'বিএসটিএ নির্দেশনা ২০২৬',
            'title_en' => 'BSTA Instruction 2026',
            'reference_no' => 'BSTA/DIR/2026/01',
            'issued_date' => '2026-11-16',
            'instruction_status' => 'active',
            'is_important' => false,
            'is_new' => true,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.central-instructions', ['organization' => $bta->id]))
            ->assertOk()
            ->assertSee('BTA Instruction 2026')
            ->assertDontSee('BSTA Instruction 2026');
    }
}
