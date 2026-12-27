<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\News;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\User;
use App\Models\WebsiteItem;
use Database\Seeders\HomepageSectionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class HomepageSectionsTest extends TestCase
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

    private function item(string $type, string $title, array $settings = [], array $attributes = []): WebsiteItem
    {
        return WebsiteItem::factory()->create(['type' => $type, 'title_en' => $title, 'title_bn' => 'শিক্ষক কর্মচারী কল্যাণ', 'settings' => $settings, ...$attributes]);
    }

    public function test_homepage_displays_current_news_upcoming_events_and_selected_video(): void
    {
        $article = News::factory()->create(['title_en' => 'Teacher welfare news', 'title_bn' => 'শিক্ষক কর্মচারী কল্যাণ', 'published_date' => today()->toDateString()]);
        News::factory()->create(['title_en' => 'Scheduled news', 'published_date' => today()->addDay()->toDateString()]);
        News::factory()->create(['title_en' => 'Hidden news', 'published_date' => today()->toDateString(), 'is_active' => false]);
        $event = $this->item('event', 'Dhaka teacher workshop', ['date' => today()->addDay()->toDateString(), 'location_en' => 'Dhaka teachers centre']);
        $this->item('event', 'Past workshop', ['date' => today()->subDay()->toDateString()]);
        $this->item('video', 'Teacher meeting video', [], ['link' => 'https://www.youtube.com/watch?v=teacher-demo', 'image_path' => 'assets/frontend/sko/assets/images/meeting.jpg']);
        $this->withSession(['locale' => 'en'])->get(route('home'))->assertOk()
            ->assertSee('Teacher welfare news')->assertSee('Dhaka teacher workshop')->assertSee('Dhaka teachers centre')->assertSee('Teacher meeting video')
            ->assertSee(route('frontend.news.show', $article), false)->assertSee(route('frontend.events.show', $event), false)
            ->assertDontSee('Scheduled news')->assertDontSee('Hidden news')->assertDontSee('Past workshop');
        $this->withSession(['locale' => 'bn'])->get(route('home'))->assertOk()->assertSee('শিক্ষক কর্মচারী কল্যাণ')->assertDontSee('Teacher welfare news');
    }

    public function test_statistics_use_live_counts_and_custom_values(): void
    {
        Member::factory()->count(2)->create(['status' => 'active']);
        Member::factory()->create(['status' => 'pending']);
        $organization = Organization::factory()->create(['name_bn' => 'ঢাকা শিক্ষক সংগঠন', 'name_en' => 'Dhaka Teacher Organization', 'status' => 'active', 'show_on_website' => true]);
        foreach (['district', 'division', 'upazila', 'thana'] as $level) {
            OrganizationUnit::factory()->create(['organization_id' => $organization->id, 'level' => $level, 'name_bn' => 'ঢাকা শিক্ষক কমিটি', 'name_en' => 'Dhaka Teacher Committee']);
        }
        foreach (['members', 'organizations', 'district-units', 'upazila-units', 'division-units', 'custom'] as $source) {
            $this->item('statistic', $source, ['source' => $source, 'value' => 123, 'suffix' => '+']);
        }
        $this->item('statistic', 'Hidden counter', ['source' => 'custom', 'value' => 999], ['is_active' => false]);
        $response = $this->get(route('home'))->assertOk()->assertDontSee('Hidden counter');
        $values = $response->viewData('statistics')->pluck('display_value', 'title_en')->all();
        $this->assertSame(['members' => 2, 'organizations' => 1, 'district-units' => 1, 'upazila-units' => 2, 'division-units' => 1, 'custom' => 123], $values);
    }

    public function test_public_news_and_event_pages_show_saved_content_and_hide_unpublished_articles(): void
    {
        $article = News::factory()->create(['title_en' => 'Welfare policy discussion', 'published_date' => today()->toDateString(), 'description_en' => '<p>Teacher welfare details</p><script>alert(1)</script>']);
        $scheduled = News::factory()->create(['title_en' => 'Future teacher announcement', 'published_date' => today()->addDay()->toDateString()]);
        $hidden = News::factory()->create(['title_en' => 'Hidden teacher announcement', 'published_date' => today()->toDateString(), 'is_active' => false]);
        $event = $this->item('event', 'Teacher training', ['date' => today()->addDays(3)->toDateString(), 'time' => '10:30', 'location_en' => 'Dhaka']);
        $this->withSession(['locale' => 'en'])->get(route('frontend.news'))->assertOk()->assertSee('Welfare policy discussion')->assertDontSee('Future teacher announcement')->assertDontSee('Hidden teacher announcement');
        $this->get(route('frontend.news.show', $article))->assertOk()->assertSee('Teacher welfare details')->assertDontSee('<script>alert(1)</script>', false);
        $this->get(route('frontend.news.show', $scheduled))->assertNotFound();
        $this->get(route('frontend.news.show', $hidden))->assertNotFound();
        $this->get(route('frontend.events.show', $event))->assertOk()->assertSee('Dhaka');
        $this->get(route('frontend.events'))->assertOk()->assertSee('Teacher training');
    }

    #[TestWith(['event'])]
    #[TestWith(['statistic'])]
    public function test_editor_can_manage_all_new_content_types(string $type): void
    {
        $payload = ['type' => $type, 'title_bn' => 'শিক্ষক কল্যাণ', 'title_en' => 'Teacher welfare', 'sort_order' => 1, 'is_active' => 1, 'settings' => $type === 'statistic' ? ['source' => 'custom', 'value' => 42] : ['date' => today()->toDateString(), 'body_en' => 'Teacher welfare details']];
        $this->actingAs($this->editor())->get(route('admin.website-items.create', ['type' => $type]))->assertOk();
        $this->post(route('admin.website-items.store'), $payload)->assertSessionHasNoErrors();
        $item = WebsiteItem::where('type', $type)->firstOrFail();
        $this->get(route('admin.website-items.edit', $item))->assertOk()->assertSee('Teacher welfare');
        $this->put(route('admin.website-items.update', $item), [...$payload, 'is_active' => 0])->assertSessionHasNoErrors();
        $this->assertFalse($item->fresh()->is_active);
        $this->delete(route('admin.website-items.destroy', $item))->assertRedirect();
        $this->assertDatabaseMissing('website_items', ['id' => $item->id]);
    }

    public function test_video_requires_valid_link_and_thumbnail_and_can_be_saved(): void
    {
        Storage::fake('uploads');
        $payload = ['type' => 'video', 'title_bn' => 'শিক্ষক সভা', 'title_en' => 'Teacher meeting', 'is_active' => 1, 'sort_order' => 1];
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), $payload)->assertSessionHasErrors(['image', 'link']);
        $image = UploadedFile::fake()->createWithContent('meeting.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8XcAAAAASUVORK5CYII='));
        $this->post(route('admin.website-items.store'), [...$payload, 'link' => 'https://www.youtube.com/watch?v=teacher-demo', 'image' => $image])->assertSessionHasNoErrors();
        Storage::disk('uploads')->assertExists(substr(WebsiteItem::firstOrFail()->image_path, 8));
    }

    public function test_dates_statistics_and_permission_boundaries_are_validated(): void
    {
        $payload = ['type' => 'event', 'title_bn' => 'শিক্ষক সভা', 'title_en' => 'Teacher meeting', 'is_active' => 1, 'sort_order' => 1, 'settings' => ['date' => 'invalid-date', 'time' => '25:90']];
        $this->actingAs(User::factory()->create())->post(route('admin.website-items.store'), $payload)->assertForbidden();
        $this->actingAs($this->editor())->post(route('admin.website-items.store'), $payload)->assertSessionHasErrors(['settings.date', 'settings.time']);
        $this->post(route('admin.website-items.store'), [...$payload, 'type' => 'statistic', 'settings' => ['source' => 'custom', 'value' => -1]])->assertSessionHasErrors('settings.value');
        $this->post(route('admin.website-items.store'), [...$payload, 'type' => 'statistic', 'settings' => ['source' => 'unknown']])->assertSessionHasErrors('settings.source');
    }

    public function test_news_list_preserves_filters_and_uses_common_pagination(): void
    {
        News::factory()->count(12)->create(['title_bn' => 'শিক্ষক কল্যাণ', 'title_en' => 'Teacher welfare report', 'published_date' => today()->toDateString()]);
        $this->get(route('frontend.news', ['search' => 'Teacher', 'per_page' => 10]))->assertOk()->assertSee('data-pagination-size', false)->assertSee('search=Teacher', false);
    }

    public function test_section_seeder_preserves_edited_content(): void
    {
        $this->seed(HomepageSectionSeeder::class);
        $this->assertDatabaseCount('website_items', 8);
        $item = WebsiteItem::where('type', 'event')->firstOrFail();
        $item->update(['title_en' => 'Edited teacher event']);
        $this->seed(HomepageSectionSeeder::class);
        $this->assertDatabaseCount('website_items', 8);
        $this->assertSame('Edited teacher event', $item->fresh()->title_en);
    }
}
