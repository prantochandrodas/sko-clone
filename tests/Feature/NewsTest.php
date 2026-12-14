<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Database\Seeders\NewsSeeder;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class NewsTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function editor(array $actions = ['view', 'create', 'edit', 'delete']): User
    {
        $user = User::factory()->create();
        foreach ($actions as $action) {
            $user->givePermissionTo(Permission::findOrCreate('news.'.$action, 'web'));
        }

        return $user;
    }

    private function payload(): array
    {
        return [
            'title_bn' => 'শিক্ষক-কর্মচারী কল্যাণ তহবিল সভা',
            'title_en' => 'Teacher-employee welfare fund meeting',
            'subtitle_bn' => 'ঢাকায় কেন্দ্রীয় কমিটির বিশেষ আলোচনা',
            'subtitle_en' => 'Special discussion of the central committee in Dhaka',
            'description_bn' => '<p>শিক্ষক ও কর্মচারীদের কল্যাণমূলক কার্যক্রম নিয়ে আলোচনা হয়।</p>',
            'description_en' => '<p>Welfare initiatives for teachers and employees were discussed.</p>',
            'link' => '/about',
            'published_date' => today()->toDateString(),
            'sort_order' => 1,
            'is_active' => 1,
        ];
    }

    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'news.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII=')
        );
    }

    public function test_authorized_editor_can_create_edit_and_delete_news(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->get(route('admin.news.create'))
            ->assertOk()
            ->assertSee('js-summernote', false)
            ->assertSee('js-select2', false);

        $this->post(route('admin.news.store'), $this->payload())->assertSessionHasNoErrors();

        $news = News::firstOrFail();

        $this->seed(TranslationSeeder::class);

        $this->withSession(['locale' => 'bn'])
            ->get(route('admin.news.index'))
            ->assertOk()
            ->assertSee('নতুন সংবাদ')
            ->assertDontSee('+ Add news');

        $this->withSession(['locale' => 'en'])
            ->get(route('admin.news.index'))
            ->assertOk()
            ->assertSee('Teacher-employee welfare fund meeting')
            ->assertSee('+ Add news')
            ->assertSee('data-pagination-size', false);

        $this->get(route('admin.news.edit', $news))->assertOk()->assertSee('Teacher-employee welfare fund meeting');

        $this->put(route('admin.news.update', $news), [
            ...$this->payload(),
            'title_en' => 'Updated teacher welfare meeting',
            'is_active' => 0,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('news', [
            'id' => $news->id,
            'title_en' => 'Updated teacher welfare meeting',
            'is_active' => false,
        ]);

        $this->delete(route('admin.news.destroy', $news))->assertRedirect(route('admin.news.index'));
        $this->assertDatabaseMissing('news', ['id' => $news->id]);
    }

    public function test_image_upload_replace_and_delete_manage_uploaded_files(): void
    {
        Storage::fake('uploads');
        $editor = $this->editor();

        $this->actingAs($editor)->post(route('admin.news.store'), [
            ...$this->payload(),
            'image' => $this->image(),
        ])->assertSessionHasNoErrors();

        $news = News::firstOrFail();
        $old = substr($news->image_path, 8);
        Storage::disk('uploads')->assertExists($old);

        $this->put(route('admin.news.update', $news), [
            ...$this->payload(),
            'image' => $this->image(),
        ])->assertSessionHasNoErrors();

        Storage::disk('uploads')->assertMissing($old);
        $new = substr($news->fresh()->image_path, 8);
        Storage::disk('uploads')->assertExists($new);

        $this->delete(route('admin.news.destroy', $news))->assertRedirect();
        Storage::disk('uploads')->assertMissing($new);
    }

    public function test_guests_and_unauthorized_users_cannot_manage_news(): void
    {
        $news = News::factory()->create();

        $this->get(route('admin.news.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create());
        $this->get(route('admin.news.index'))->assertForbidden();
        $this->post(route('admin.news.store'), $this->payload())->assertForbidden();
        $this->put(route('admin.news.update', $news), $this->payload())->assertForbidden();
        $this->delete(route('admin.news.destroy', $news))->assertForbidden();

        $this->actingAs($this->editor(['view']))
            ->get(route('admin.news.index'))
            ->assertOk()
            ->assertDontSee(route('admin.news.create'), false);
    }

    public function test_frontend_news_pages_render_safe_summernote_html_and_paginate(): void
    {
        News::factory()->count(12)->create([
            'title_bn' => 'শিক্ষক অধিকার সম্মেলন',
            'title_en' => 'Teacher rights conference',
            'description_en' => '<p><strong>Important</strong> update</p><script>alert(1)</script>',
            'published_date' => today()->toDateString(),
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.news', ['search' => 'Teacher', 'per_page' => 10]))
            ->assertOk()
            ->assertSee('Teacher rights conference')
            ->assertSee('data-pagination-size', false)
            ->assertSee('search=Teacher', false);

        $article = News::firstOrFail();
        $this->withSession(['locale' => 'en'])
            ->get(route('frontend.news.show', $article))
            ->assertOk()
            ->assertSee('<p><strong>Important</strong> update</p>', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_news_seeder_does_not_overwrite_existing_news(): void
    {
        $this->seed(NewsSeeder::class);
        $this->assertDatabaseCount('news', 3);

        $first = News::firstOrFail();
        $first->update(['title_en' => 'Edited teacher news']);

        $this->seed(NewsSeeder::class);
        $this->assertDatabaseCount('news', 3);
        $this->assertSame('Edited teacher news', $first->fresh()->title_en);
    }
}
