<?php

namespace Tests\Feature;

use App\Models\Notice;
use App\Models\NoticeCategory;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\NoticeCategorySeeder;
use Database\Seeders\NoticeSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class NoticeTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function editor(array $actions = ['view', 'create', 'edit', 'delete']): User
    {
        $user = User::factory()->create();
        foreach (['notice-categories', 'notices'] as $module) {
            foreach ($actions as $action) {
                $user->givePermissionTo(Permission::findOrCreate($module.'.'.$action, 'web'));
            }
        }

        return $user;
    }

    private function categoryPayload(): array
    {
        return [
            'name_bn' => 'কেন্দ্রীয় নির্দেশনা',
            'name_en' => 'Central Directives',
            'badge_bn' => 'কেন্দ্রীয়',
            'badge_en' => 'Central',
            'badge_class' => 'badge-central',
            'icon' => 'fa-solid fa-landmark',
            'sort_order' => 1,
            'is_active' => 1,
        ];
    }

    private function noticePayload(int $categoryId, ?int $organizationId = null): array
    {
        return [
            'notice_category_id' => $categoryId,
            'organization_id' => $organizationId,
            'title_bn' => 'কেন্দ্রীয় সম্মেলন ২০২৬ অংশগ্রহণ সংক্রান্ত নির্দেশনা',
            'title_en' => 'Instructions for Central Conference 2026',
            'circular_no' => 'SKO/Notice-128/2026',
            'description_bn' => '<p>সম্মেলনে অংশগ্রহণের জন্য প্রয়োজনীয় নির্দেশনা।</p>',
            'description_en' => '<p>Required instructions for participating in the conference.</p>',
            'published_date' => today()->toDateString(),
            'is_important' => 1,
            'is_new' => 1,
            'sort_order' => 1,
            'is_active' => 1,
        ];
    }

    private function pdfFile(string $name = 'notice.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n"
        );
    }

    public function test_authorized_editor_can_manage_notice_categories(): void
    {
        $editor = $this->editor();
        $this->seed(TranslationSeeder::class);

        $this->actingAs($editor)->get(route('admin.notice-categories.create'))
            ->assertOk()
            ->assertSee('js-select2', false)
            ->assertSee('data-icon-picker', false);

        $this->post(route('admin.notice-categories.store'), [
            ...$this->categoryPayload(),
            'icon' => 'solid:fa-landmark',
        ])->assertRedirect(route('admin.notice-categories.index'));

        $category = NoticeCategory::firstOrFail();
        $this->assertSame('fa-solid fa-landmark', $category->icon);

        $this->withSession(['locale' => 'bn'])
            ->get(route('admin.notice-categories.index'))
            ->assertOk()
            ->assertSee('নতুন নোটিশ ক্যাটাগরি')
            ->assertSee('কেন্দ্রীয় নির্দেশনা');

        $this->withSession(['locale' => 'en'])
            ->get(route('admin.notice-categories.index'))
            ->assertOk()
            ->assertSee('Central Directives')
            ->assertSee('data-pagination-size', false);

        $this->get(route('admin.notice-categories.edit', $category))
            ->assertOk()
            ->assertSee('Central Directives');

        $this->put(route('admin.notice-categories.update', $category), [
            ...$this->categoryPayload(),
            'name_en' => 'Updated Central Directives',
            'is_active' => 0,
        ])->assertRedirect(route('admin.notice-categories.index'));

        $this->assertDatabaseHas('notice_categories', [
            'id' => $category->id,
            'name_en' => 'Updated Central Directives',
            'is_active' => false,
        ]);

        $this->delete(route('admin.notice-categories.destroy', $category))
            ->assertRedirect(route('admin.notice-categories.index'));

        $this->assertDatabaseMissing('notice_categories', ['id' => $category->id]);
    }

    public function test_authorized_editor_can_manage_notices_and_files(): void
    {
        Storage::fake('uploads');
        $editor = $this->editor();
        $this->seed(TranslationSeeder::class);
        $category = NoticeCategory::factory()->create();

        $this->actingAs($editor)->get(route('admin.notices.create'))
            ->assertOk()
            ->assertSee('js-summernote', false)
            ->assertSee('js-select2', false);

        $this->post(route('admin.notices.store'), [
            ...$this->noticePayload($category->id),
            'file' => $this->pdfFile('first.pdf'),
        ])->assertRedirect(route('admin.notices.index'));

        $notice = Notice::firstOrFail();
        $oldFile = substr($notice->file_path, 8);
        Storage::disk('uploads')->assertExists($oldFile);

        $this->withSession(['locale' => 'bn'])
            ->get(route('admin.notices.index'))
            ->assertOk()
            ->assertSee('নতুন নোটিশ')
            ->assertSee('SKO/Notice-128/2026');

        $this->withSession(['locale' => 'en'])
            ->get(route('admin.notices.index'))
            ->assertOk()
            ->assertSee('SKO/Notice-128/2026')
            ->assertSee('data-pagination-size', false);

        $this->get(route('admin.notices.edit', $notice))
            ->assertOk()
            ->assertSee('Instructions for Central Conference 2026');

        $this->put(route('admin.notices.update', $notice), [
            ...$this->noticePayload($category->id),
            'title_en' => 'Updated Central Notice',
            'file' => $this->pdfFile('second.pdf'),
        ])->assertRedirect(route('admin.notices.index'));

        Storage::disk('uploads')->assertMissing($oldFile);
        $newFile = substr($notice->fresh()->file_path, 8);
        Storage::disk('uploads')->assertExists($newFile);

        $this->put(route('admin.notices.update', $notice), [
            ...$this->noticePayload($category->id),
            'remove_file' => 1,
        ])->assertRedirect(route('admin.notices.index'));

        Storage::disk('uploads')->assertMissing($newFile);
        $this->assertNull($notice->fresh()->file_path);

        $this->put(route('admin.notices.update', $notice), [
            ...$this->noticePayload($category->id),
            'file' => $this->pdfFile('third.pdf'),
        ])->assertRedirect(route('admin.notices.index'));

        $thirdFile = substr($notice->fresh()->file_path, 8);
        Storage::disk('uploads')->assertExists($thirdFile);

        $this->delete(route('admin.notices.destroy', $notice))
            ->assertRedirect(route('admin.notices.index'));

        Storage::disk('uploads')->assertMissing($thirdFile);
        $this->assertDatabaseMissing('notices', ['id' => $notice->id]);
    }

    public function test_guests_and_unauthorized_users_cannot_manage_notices(): void
    {
        $category = NoticeCategory::factory()->create();
        $notice = Notice::factory()->create(['notice_category_id' => $category->id]);

        $this->get(route('admin.notice-categories.index'))->assertRedirect(route('login'));
        $this->get(route('admin.notices.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create());
        $this->get(route('admin.notice-categories.index'))->assertForbidden();
        $this->post(route('admin.notice-categories.store'), $this->categoryPayload())->assertForbidden();
        $this->get(route('admin.notices.index'))->assertForbidden();
        $this->post(route('admin.notices.store'), $this->noticePayload($category->id))->assertForbidden();
        $this->put(route('admin.notices.update', $notice), $this->noticePayload($category->id))->assertForbidden();
        $this->delete(route('admin.notices.destroy', $notice))->assertForbidden();

        $this->actingAs($this->editor(['view']))
            ->get(route('admin.notices.index'))
            ->assertOk()
            ->assertDontSee(route('admin.notices.create'), false);
    }

    public function test_frontend_notices_page_filters_paginates_and_renders_details(): void
    {
        $central = NoticeCategory::factory()->create([
            'name_bn' => 'কেন্দ্রীয় নির্দেশনা',
            'name_en' => 'Central Directives',
            'badge_bn' => 'কেন্দ্রীয়',
            'badge_en' => 'Central',
            'badge_class' => 'badge-central',
        ]);
        $training = NoticeCategory::factory()->create([
            'name_bn' => 'প্রশিক্ষণ ও কর্মশালা',
            'name_en' => 'Training & Workshop',
            'badge_bn' => 'প্রশিক্ষণ',
            'badge_en' => 'Training',
            'badge_class' => 'badge-training',
        ]);

        $org = Organization::factory()->create([
            'name_bn' => 'বাংলাদেশ শিক্ষক সমিতি',
            'name_en' => 'Bangladesh Teachers Association',
            'status' => 'active',
        ]);

        $importantNotice = Notice::factory()->create([
            'notice_category_id' => $central->id,
            'organization_id' => $org->id,
            'title_bn' => 'গুরুত্বপূর্ণ কেন্দ্রীয় সম্মেলন বিজ্ঞপ্তি',
            'title_en' => 'Important Central Conference Notice',
            'circular_no' => 'SKO/Notice-901/2026',
            'description_en' => '<p><strong>Official</strong> circular</p><script>alert(1)</script>',
            'published_date' => '2026-05-10',
            'is_important' => true,
            'is_new' => true,
            'is_active' => true,
        ]);

        Notice::factory()->count(11)->create([
            'notice_category_id' => $training->id,
            'title_bn' => 'প্রশিক্ষণ কর্মশালা নোটিশ',
            'title_en' => 'Workshop Training Notice',
            'published_date' => '2025-04-15',
            'is_important' => false,
            'is_new' => false,
            'is_active' => true,
        ]);

        $draftNotice = Notice::factory()->create([
            'notice_category_id' => $central->id,
            'title_en' => 'Hidden Inactive Notice',
            'is_active' => false,
        ]);

        $futureNotice = Notice::factory()->create([
            'notice_category_id' => $central->id,
            'title_en' => 'Future Scheduled Notice',
            'published_date' => today()->addDays(5)->toDateString(),
            'is_active' => true,
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.notices', ['per_page' => 10]))
            ->assertOk()
            ->assertSee('Important Central Conference Notice')
            ->assertSee('SKO/Notice-901/2026')
            ->assertSee('data-pagination-size', false)
            ->assertDontSee('Hidden Inactive Notice')
            ->assertDontSee('Future Scheduled Notice');

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.notices', ['category' => $central->id, 'organization' => $org->id, 'year' => 2026, 'status' => 'important', 'search' => 'SKO/Notice-901/2026']))
            ->assertOk()
            ->assertViewHas('notices', fn ($paginator) => $paginator->total() === 1 && $paginator->first()->is($importantNotice))
            ->assertSee('Important Central Conference Notice');

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.notices.show', $importantNotice))
            ->assertOk()
            ->assertSee('<p><strong>Official</strong> circular</p>', false)
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->get(route('frontend.notices.show', $draftNotice))->assertNotFound();
        $this->get(route('frontend.notices.show', $futureNotice))->assertNotFound();
    }

    public function test_notice_seeders_do_not_overwrite_existing_records(): void
    {
        $this->seed(NoticeCategorySeeder::class);
        $this->seed(NoticeSeeder::class);

        $this->assertDatabaseCount('notice_categories', 8);
        $this->assertDatabaseCount('notices', 8);

        $firstCategory = NoticeCategory::firstOrFail();
        $firstCategory->update(['name_en' => 'Edited Category Name']);

        $firstNotice = Notice::firstOrFail();
        $firstNotice->update(['title_en' => 'Edited Notice Title']);

        $this->seed(NoticeCategorySeeder::class);
        $this->seed(NoticeSeeder::class);

        $this->assertDatabaseCount('notice_categories', 8);
        $this->assertDatabaseCount('notices', 8);
        $this->assertSame('Edited Category Name', $firstCategory->fresh()->name_en);
        $this->assertSame('Edited Notice Title', $firstNotice->fresh()->title_en);
    }
}
