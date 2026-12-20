<?php

namespace Tests\Feature;

use App\Models\WebsiteItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeEducationalResourcesTest extends TestCase
{
    use RefreshDatabase;

    private function makeResources(int $count): void
    {
        foreach (range(1, $count) as $number) {
            WebsiteItem::create([
                'type' => 'edu-resources',
                'title_bn' => "Resource {$number}",
                'title_en' => "Resource {$number}",
                'link' => "https://site{$number}.gov.bd",
                'sort_order' => $number,
                'is_active' => true,
                'settings' => ['group' => 'resource'],
            ]);
        }
    }

    public function test_home_page_shows_first_ten_resources_with_load_more(): void
    {
        $this->makeResources(12);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('site10.gov.bd')
            ->assertDontSee('site11.gov.bd')
            ->assertSee('homeResMoreBtn', false);
    }

    public function test_load_more_returns_next_resources(): void
    {
        $this->makeResources(12);

        $this->getJson(route('frontend.educational-resources.more', ['offset' => 10]))
            ->assertOk()
            ->assertJsonPath('has_more', false)
            ->assertJsonPath('next_offset', 12)
            ->assertSee('site11.gov.bd', false);
    }
}
