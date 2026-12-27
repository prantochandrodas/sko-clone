<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WebsiteItem;
use Database\Seeders\EducationalResourcesPageSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class EducationalResourcesPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function editor(): User
    {
        $user = User::factory()->create();
        foreach (['view', 'create', 'edit', 'delete'] as $action) {
            $user->givePermissionTo(Permission::findOrCreate('website.'.$action, 'web'));
        }
        foreach (array_keys(WebsiteItem::TYPES) as $type) {
            $user->givePermissionTo(Permission::findOrCreate(WebsiteItem::viewPermission($type), 'web'));
        }

        return $user;
    }

    public function test_educational_resources_renders_localized_sections_php_filters_and_pagination(): void
    {
        $this->seed([EducationalResourcesPageSeeder::class, TranslationSeeder::class]);

        WebsiteItem::factory()->create([
            'type' => 'edu-resources',
            'title_en' => 'Hidden education portal',
            'title_bn' => 'লুকানো শিক্ষা পোর্টাল',
            'link' => 'https://hidden.example.test',
            'settings' => ['group' => 'resource', 'categories' => ['teacher'], 'levels' => ['school']],
            'is_active' => false,
        ]);

        WebsiteItem::factory()->create([
            'type' => 'edu-resources',
            'title_en' => 'Extra Teacher Training Portal',
            'title_bn' => 'অতিরিক্ত শিক্ষক প্রশিক্ষণ পোর্টাল',
            'link' => 'https://training.example.test',
            'settings' => ['group' => 'resource', 'categories' => ['training'], 'levels' => ['college']],
            'sort_order' => 50,
            'is_active' => true,
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.educational-resources', ['per_page' => 10]))
            ->assertOk()
            ->assertViewHas('resources', fn ($rows) => $rows->perPage() === 10 && $rows->total() === 11)
            ->assertSee('class="app-pagination"', false)
            ->assertSee('Ministry of Education')
            ->assertSee('Student services')
            ->assertDontSee('Hidden education portal')
            ->assertDontSee('data-design-preview', false);

        $this->withSession(['locale' => 'bn'])
            ->get(route('frontend.educational-resources', ['category' => 'curriculum', 'level' => 'school', 'search' => 'NCTB']))
            ->assertOk()
            ->assertSee('জাতীয় শিক্ষাক্রম ও পাঠ্যপুস্তক বোর্ড')
            ->assertDontSee('বাংলাদেশ বিশ্ববিদ্যালয় মঞ্জুরী কমিশন (UGC)');
    }

    public function test_educational_resources_renders_cleanly_when_empty(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.educational-resources'))
            ->assertOk()
            ->assertSee('No websites found')
            ->assertDontSee('data-design-preview', false);
    }

    public function test_editor_can_manage_educational_resources_and_documents_with_validation(): void
    {
        Storage::fake('uploads');
        $editor = $this->editor();

        $this->actingAs($editor)
            ->get(route('admin.website-items.create', ['type' => 'edu-resources']))
            ->assertOk()
            ->assertSee('name="settings[group]"', false)
            ->assertSee('name="settings[categories][]"', false)
            ->assertSee('name="settings[levels][]"', false);

        $resourcePayload = [
            'type' => 'edu-resources',
            'title_bn' => 'বাংলাদেশ কারিগরি শিক্ষা বোর্ড',
            'title_en' => 'Bangladesh Technical Education Board',
            'subtitle_bn' => 'কারিগরি শিক্ষা, পরীক্ষার ফলাফল ও কারিকুলাম',
            'subtitle_en' => 'Technical education, exam results and curriculum',
            'link' => 'https://www.bteb.gov.bd',
            'icon' => 'solid:fa-gears',
            'settings' => [
                'group' => 'resource',
                'categories' => ['institution', 'curriculum'],
                'levels' => ['school', 'college'],
            ],
            'sort_order' => 1,
            'is_active' => 1,
        ];

        $this->post(route('admin.website-items.store'), $resourcePayload)->assertSessionHasNoErrors();
        $resource = WebsiteItem::firstOrFail();

        $this->post(route('admin.website-items.store'), [
            'type' => 'edu-resources',
            'title_bn' => 'কারিগরি শিক্ষা নীতিমালা',
            'title_en' => 'Technical education policy',
            'settings' => ['group' => 'document'],
            'document' => UploadedFile::fake()->create('policy.pdf', 1, 'application/pdf'),
            'sort_order' => 2,
            'is_active' => 1,
        ])->assertSessionHasNoErrors();

        $document = WebsiteItem::where('settings->group', 'document')->firstOrFail();
        Storage::disk('uploads')->assertExists(substr($document->link, 9));

        WebsiteItem::factory()->count(9)->create([
            'type' => 'edu-resources',
            'settings' => ['group' => 'resource'],
        ]);

        $this->get(route('admin.website-items.index', ['type' => 'edu-resources', 'per_page' => 10]))
            ->assertOk()
            ->assertViewHas('items', fn ($items) => $items->perPage() === 10 && $items->total() === 11)
            ->assertSee('class="app-pagination"', false);

        $this->put(route('admin.website-items.update', $resource), [...$resourcePayload, 'is_active' => 0])
            ->assertSessionHasNoErrors();

        $this->delete(route('admin.website-items.destroy', $document))->assertRedirect();
        Storage::disk('uploads')->assertMissing(substr($document->link, 9));

        $this->post(route('admin.website-items.store'), [
            'type' => 'edu-resources',
            'title_bn' => 'অবৈধ লিংক',
            'title_en' => 'Invalid link',
            'link' => 'javascript:alert(1)',
            'settings' => ['group' => 'resource'],
            'sort_order' => 3,
            'is_active' => 1,
        ])->assertSessionHasErrors('link');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.website-items.store'), $resourcePayload)
            ->assertForbidden();
    }

    public function test_educational_resources_seeder_is_idempotent_and_preserves_edits(): void
    {
        $this->seed(EducationalResourcesPageSeeder::class);
        $count = WebsiteItem::where('type', 'edu-resources')->count();
        $this->assertSame(36, $count);

        $hero = WebsiteItem::where('type', 'edu-resources')->where('settings->group', 'hero')->firstOrFail();
        $hero->update(['title_en' => 'Updated Educational Portal', 'is_active' => false]);

        $this->seed(EducationalResourcesPageSeeder::class);
        $this->assertSame($count, WebsiteItem::where('type', 'edu-resources')->count());
        $this->assertSame('Updated Educational Portal', $hero->fresh()->title_en);
        $this->assertFalse($hero->fresh()->is_active);
    }
}
