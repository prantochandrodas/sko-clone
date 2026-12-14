<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class EventTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function editor(array $actions = ['view', 'create', 'edit', 'delete']): User
    {
        $user = User::factory()->create();
        foreach ($actions as $action) {
            $user->givePermissionTo(Permission::findOrCreate('events.'.$action, 'web'));
        }

        return $user;
    }

    public function test_admin_events_page_translates_add_event_button_and_labels_in_bangla_and_english(): void
    {
        $editor = $this->editor();
        $this->seed(TranslationSeeder::class);

        Event::create([
            'title_bn' => 'বিভাগীয় সমন্বয় সভা',
            'title_en' => 'Divisional coordination meeting',
            'event_date' => today()->addDays(5)->toDateString(),
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($editor)
            ->withSession(['locale' => 'bn'])
            ->get(route('admin.events.index'))
            ->assertOk()
            ->assertSee('নতুন ইভেন্ট')
            ->assertDontSee('+ Add event')
            ->assertSee('অনুষ্ঠানের অবস্থা')
            ->assertSee('আসন্ন');

        $this->withSession(['locale' => 'en'])
            ->get(route('admin.events.index'))
            ->assertOk()
            ->assertSee('+ Add event')
            ->assertSee('Manage events in Bangla and English');

        $this->withSession(['locale' => 'bn'])
            ->get(route('admin.events.create'))
            ->assertOk()
            ->assertSee('শুরুর সময়')
            ->assertSee('js-summernote', false)
            ->assertSee('js-select2', false);
    }
}
