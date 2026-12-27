<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WebsiteItem;
use Database\Seeders\ConstitutionPageSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ConstitutionPageTest extends TestCase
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

    private function payload(): array
    {
        return ['type' => 'constitution', 'title_bn' => 'সদস্যদের অধিকার', 'title_en' => 'Member rights', 'is_active' => 1, 'sort_order' => 1, 'settings' => ['group' => 'chapter', 'kind' => 'chapter', 'body_bn' => 'শিক্ষক কর্মচারীদের কল্যাণ', 'body_en' => 'Teacher employee welfare']];
    }

    public function test_saved_chapters_are_localized_ordered_and_escaped(): void
    {
        WebsiteItem::factory()->create([...$this->payload(), 'title_en' => 'Later chapter', 'sort_order' => 20]);
        WebsiteItem::factory()->create([...$this->payload(), 'title_en' => '<script>alert(1)</script>']);
        WebsiteItem::factory()->create([...$this->payload(), 'title_en' => 'Hidden chapter', 'is_active' => false]);
        $this->withSession(['locale' => 'en'])->get(route('frontend.constitution'))->assertOk()->assertSeeInOrder(['&lt;script&gt;alert(1)&lt;/script&gt;', 'Later chapter'], false)->assertSee('Teacher employee welfare')->assertDontSee('Hidden chapter')->assertDontSee('<script>alert(1)</script>', false);
        $this->withSession(['locale' => 'bn'])->get(route('frontend.constitution'))->assertOk()->assertSee('সদস্যদের অধিকার')->assertSee('শিক্ষক কর্মচারীদের কল্যাণ');
    }

    public function test_editor_can_manage_chapters_and_pdf_uploads(): void
    {
        Storage::fake('uploads');
        $this->actingAs($this->editor())->get(route('admin.website-items.create', ['type' => 'constitution']))->assertOk()->assertSee('name="settings[kind]"', false);
        $this->post(route('admin.website-items.store'), $this->payload())->assertSessionHasNoErrors();
        $chapter = WebsiteItem::firstOrFail();
        $this->put(route('admin.website-items.update', $chapter), [...$this->payload(), 'is_active' => 0])->assertSessionHasNoErrors();
        $this->get(route('admin.website-items.edit', $chapter))->assertOk();
        $this->get(route('admin.website-items.index', ['type' => 'constitution']))->assertOk();
        $this->delete(route('admin.website-items.destroy', $chapter))->assertRedirect();
        $this->assertDatabaseMissing('website_items', ['id' => $chapter->id]);
        $this->post(route('admin.website-items.store'), [...$this->payload(), 'settings' => ['group' => 'document'], 'document' => UploadedFile::fake()->create('constitution.pdf', 1, 'application/pdf')])->assertSessionHasNoErrors();
        $document = WebsiteItem::firstOrFail();
        Storage::disk('uploads')->assertExists(substr($document->link, 9));
        $this->get(route('frontend.constitution'))->assertOk()->assertSee($document->link, false);
        $this->delete(route('admin.website-items.destroy', $document))->assertRedirect();
        Storage::disk('uploads')->assertMissing(substr($document->link, 9));
    }

    public function test_invalid_chapter_ranges_and_missing_content_are_rejected(): void
    {
        $this->actingAs($this->editor());
        $payload = $this->payload();
        $payload['settings'] = ['group' => 'chapter', 'kind' => 'chapter', 'page_start' => 10, 'page_end' => 2];
        $this->post(route('admin.website-items.store'), $payload)->assertSessionHasErrors('settings.page_end');
        $payload['settings'] = ['group' => 'chapter', 'kind' => 'chapter'];
        $this->post(route('admin.website-items.store'), $payload)->assertSessionHasErrors('settings.page_start');
        $payload['settings'] = ['group' => 'chapter', 'kind' => 'chapter', 'page_start' => 2, 'page_end' => 3];
        $this->post(route('admin.website-items.store'), $payload)->assertSessionHasNoErrors();
    }

    public function test_seed_is_idempotent_and_preserves_edits(): void
    {
        $this->seed(ConstitutionPageSeeder::class);
        $count = WebsiteItem::count();
        $hero = WebsiteItem::where('settings->group', 'hero')->firstOrFail();
        $hero->update(['title_en' => 'Updated teacher constitution']);
        $this->seed(ConstitutionPageSeeder::class);
        $this->assertSame($count, WebsiteItem::count());
        $this->withSession(['locale' => 'en'])->get(route('frontend.constitution'))->assertOk()->assertSee('Updated teacher constitution')->assertSee('Membership')->assertSee('Full constitution');
    }

    public function test_missing_pdf_is_not_linked_and_permissions_are_required(): void
    {
        WebsiteItem::factory()->create([...$this->payload(), 'settings' => ['group' => 'document'], 'link' => '/uploads/website/documents/missing.pdf']);
        $this->get(route('frontend.constitution'))->assertOk()->assertDontSee('href="/uploads/website/documents/missing.pdf"', false);
        $this->actingAs(User::factory()->create())->post(route('admin.website-items.store'), $this->payload())->assertForbidden();
    }
}
