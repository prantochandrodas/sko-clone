<?php

namespace Tests\Feature;

use App\Models\Publication;
use App\Models\PublicationCategory;
use App\Models\PublicationSubscriber;
use App\Models\User;
use Database\Seeders\PublicationCategorySeeder;
use Database\Seeders\PublicationSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PublicationTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function editor(array $actions = ['view', 'create', 'edit', 'delete']): User
    {
        $user = User::factory()->create();
        foreach (['publication-categories', 'publications', 'publication-subscribers'] as $module) {
            foreach ($actions as $action) {
                if ($module === 'publication-subscribers' && in_array($action, ['create', 'edit'], true)) {
                    continue;
                }
                $user->givePermissionTo(Permission::findOrCreate($module.'.'.$action, 'web'));
            }
        }

        return $user;
    }

    private function categoryPayload(): array
    {
        return [
            'name_bn' => 'নিয়মিত পত্রিকা',
            'name_en' => 'Regular Newspaper',
            'icon' => 'fa-regular fa-newspaper',
            'color_class' => 'bg-blue',
            'sort_order' => 1,
            'is_active' => 1,
        ];
    }

    private function publicationPayload(int $categoryId): array
    {
        return [
            'publication_category_id' => $categoryId,
            'title_bn' => 'SKO বার্তা',
            'title_en' => 'SKO Barta',
            'subtitle_bn' => 'কেন্দ্রীয় মাসিক সংবাদপত্র',
            'subtitle_en' => 'Central Monthly Newspaper',
            'description_bn' => '<p>SKO-এর কার্যক্রম ও শিক্ষা বিষয়ক নিয়মিত প্রকাশনা।</p>',
            'description_en' => '<p>Regular SKO publication on educational updates.</p>',
            'issue_info_bn' => '৩য় বর্ষ, ১০ম সংখ্যা',
            'issue_info_en' => 'Vol. 3, Issue 10',
            'file_size_label' => '12.8 MB',
            'published_date' => today()->toDateString(),
            'is_featured' => 1,
            'sort_order' => 1,
            'is_active' => 1,
        ];
    }

    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'cover.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII=')
        );
    }

    private function pdfFile(string $name = 'publication.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n"
        );
    }

    public function test_authorized_editor_can_manage_publication_categories(): void
    {
        $editor = $this->editor();
        $this->seed(TranslationSeeder::class);

        $this->actingAs($editor)->get(route('admin.publication-categories.create'))
            ->assertOk()
            ->assertSee('js-select2', false)
            ->assertSee('data-icon-picker', false);

        $this->post(route('admin.publication-categories.store'), [
            ...$this->categoryPayload(),
            'icon' => 'regular:fa-newspaper',
        ])->assertRedirect(route('admin.publication-categories.index'));

        $category = PublicationCategory::firstOrFail();
        $this->assertSame('fa-regular fa-newspaper', $category->icon);

        $this->withSession(['locale' => 'bn'])
            ->get(route('admin.publication-categories.index'))
            ->assertOk()
            ->assertSee('নতুন প্রকাশনা ক্যাটাগরি')
            ->assertSee('নিয়মিত পত্রিকা');

        $this->withSession(['locale' => 'en'])
            ->get(route('admin.publication-categories.index'))
            ->assertOk()
            ->assertSee('Regular Newspaper')
            ->assertSee('data-pagination-size', false);

        $this->get(route('admin.publication-categories.edit', $category))
            ->assertOk()
            ->assertSee('Regular Newspaper');

        $this->put(route('admin.publication-categories.update', $category), [
            ...$this->categoryPayload(),
            'name_en' => 'Updated Regular Newspaper',
            'is_active' => 0,
        ])->assertRedirect(route('admin.publication-categories.index'));

        $this->assertDatabaseHas('publication_categories', [
            'id' => $category->id,
            'name_en' => 'Updated Regular Newspaper',
            'is_active' => false,
        ]);

        $this->delete(route('admin.publication-categories.destroy', $category))
            ->assertRedirect(route('admin.publication-categories.index'));

        $this->assertDatabaseMissing('publication_categories', ['id' => $category->id]);
    }

    public function test_authorized_editor_can_manage_publications_and_files(): void
    {
        Storage::fake('uploads');
        $editor = $this->editor();
        $this->seed(TranslationSeeder::class);
        $category = PublicationCategory::factory()->create();

        $this->actingAs($editor)->get(route('admin.publications.create'))
            ->assertOk()
            ->assertSee('js-summernote', false)
            ->assertSee('js-select2', false);

        $this->post(route('admin.publications.store'), [
            ...$this->publicationPayload($category->id),
            'cover_image' => $this->image(),
            'file' => $this->pdfFile('first.pdf'),
        ])->assertRedirect(route('admin.publications.index'));

        $publication = Publication::firstOrFail();
        $oldCover = substr($publication->cover_image_path, 8);
        $oldFile = substr($publication->file_path, 8);
        Storage::disk('uploads')->assertExists($oldCover);
        Storage::disk('uploads')->assertExists($oldFile);

        $this->withSession(['locale' => 'bn'])
            ->get(route('admin.publications.index'))
            ->assertOk()
            ->assertSee('নতুন প্রকাশনা')
            ->assertSee('SKO বার্তা');

        $this->put(route('admin.publications.update', $publication), [
            ...$this->publicationPayload($category->id),
            'title_en' => 'Updated SKO Barta',
            'cover_image' => $this->image(),
            'file' => $this->pdfFile('second.pdf'),
        ])->assertRedirect(route('admin.publications.index'));

        Storage::disk('uploads')->assertMissing($oldCover);
        Storage::disk('uploads')->assertMissing($oldFile);
        $newCover = substr($publication->fresh()->cover_image_path, 8);
        $newFile = substr($publication->fresh()->file_path, 8);
        Storage::disk('uploads')->assertExists($newCover);
        Storage::disk('uploads')->assertExists($newFile);

        $this->delete(route('admin.publications.destroy', $publication))
            ->assertRedirect(route('admin.publications.index'));

        Storage::disk('uploads')->assertMissing($newCover);
        Storage::disk('uploads')->assertMissing($newFile);
        $this->assertDatabaseMissing('publications', ['id' => $publication->id]);
    }

    public function test_guests_and_unauthorized_users_cannot_manage_publications(): void
    {
        $category = PublicationCategory::factory()->create();
        $publication = Publication::factory()->create(['publication_category_id' => $category->id]);

        $this->get(route('admin.publication-categories.index'))->assertRedirect(route('login'));
        $this->get(route('admin.publications.index'))->assertRedirect(route('login'));
        $this->get(route('admin.publication-subscribers.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create());
        $this->get(route('admin.publication-categories.index'))->assertForbidden();
        $this->post(route('admin.publication-categories.store'), $this->categoryPayload())->assertForbidden();
        $this->get(route('admin.publications.index'))->assertForbidden();
        $this->post(route('admin.publications.store'), $this->publicationPayload($category->id))->assertForbidden();
        $this->put(route('admin.publications.update', $publication), $this->publicationPayload($category->id))->assertForbidden();
        $this->delete(route('admin.publications.destroy', $publication))->assertForbidden();
        $this->get(route('admin.publication-subscribers.index'))->assertForbidden();
    }

    public function test_frontend_publications_page_filters_downloads_and_subscribes(): void
    {
        $newsCat = PublicationCategory::factory()->create([
            'name_bn' => 'নিয়মিত পত্রিকা',
            'name_en' => 'Regular Newspaper',
        ]);
        $researchCat = PublicationCategory::factory()->create([
            'name_bn' => 'গবেষণা ও প্রতিবেদন',
            'name_en' => 'Research & Reports',
        ]);

        $featured = Publication::factory()->create([
            'publication_category_id' => $newsCat->id,
            'title_bn' => 'SKO বার্তা বিশেষ সংখ্যা',
            'title_en' => 'SKO Barta Featured Edition',
            'description_en' => '<p><strong>Featured</strong> summary</p><script>alert(1)</script>',
            'file_path' => 'assets/frontend/sko/assets/pdf/annual-activity-report.pdf',
            'download_count' => 10,
            'is_featured' => true,
            'is_active' => true,
        ]);

        Publication::factory()->count(11)->create([
            'publication_category_id' => $researchCat->id,
            'title_bn' => 'শিক্ষা গবেষণা প্রতিবেদন',
            'title_en' => 'Education Research Report',
            'is_featured' => false,
            'is_active' => true,
        ]);

        $draft = Publication::factory()->create([
            'publication_category_id' => $newsCat->id,
            'title_en' => 'Draft Hidden Publication',
            'is_active' => false,
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.publications'))
            ->assertOk()
            ->assertSee('SKO Barta Featured Edition')
            ->assertDontSee('Draft Hidden Publication');

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.publications', ['category' => $newsCat->id, 'search' => 'Featured', 'per_page' => 10]))
            ->assertOk()
            ->assertViewHas('archivedPublications', fn ($paginator) => $paginator->total() === 1 && $paginator->first()->is($featured))
            ->assertSee('data-pagination-size', false);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.publications.show', $featured))
            ->assertOk()
            ->assertSee('<p><strong>Featured</strong> summary</p>', false)
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->get(route('frontend.publications.show', $draft))->assertNotFound();

        $this->get(route('frontend.publications.download', $featured))->assertDownload('annual-activity-report.pdf');
        $this->assertSame(11, $featured->fresh()->download_count);

        $this->post(route('frontend.publications.subscribe'), [
            'email' => 'teacher@example.org',
        ])->assertRedirect();

        $this->assertDatabaseHas('publication_subscribers', [
            'email' => 'teacher@example.org',
            'is_active' => true,
        ]);

        $editor = $this->editor();
        $subscriber = PublicationSubscriber::firstOrFail();

        $this->actingAs($editor)
            ->get(route('admin.publication-subscribers.index'))
            ->assertOk()
            ->assertSee('teacher@example.org');

        $this->delete(route('admin.publication-subscribers.destroy', $subscriber))
            ->assertRedirect(route('admin.publication-subscribers.index'));

        $this->assertDatabaseMissing('publication_subscribers', ['id' => $subscriber->id]);
    }

    public function test_publication_seeders_do_not_overwrite_existing_records(): void
    {
        $this->seed(PublicationCategorySeeder::class);
        $this->seed(PublicationSeeder::class);

        $this->assertDatabaseCount('publication_categories', 7);
        $this->assertDatabaseCount('publications', 7);

        $firstCategory = PublicationCategory::firstOrFail();
        $firstCategory->update(['name_en' => 'Edited Pub Category']);

        $firstPublication = Publication::firstOrFail();
        $firstPublication->update(['title_en' => 'Edited Pub Title']);

        $this->seed(PublicationCategorySeeder::class);
        $this->seed(PublicationSeeder::class);

        $this->assertDatabaseCount('publication_categories', 7);
        $this->assertDatabaseCount('publications', 7);
        $this->assertSame('Edited Pub Category', $firstCategory->fresh()->name_en);
        $this->assertSame('Edited Pub Title', $firstPublication->fresh()->title_en);
    }
}
