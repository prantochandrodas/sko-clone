<?php

namespace Tests\Feature;

use App\Models\Translation;
use App\Models\User;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_language_switch_is_validated_and_persists_for_guest_pages(): void
    {
        $this->seed(TranslationSeeder::class);
        $this->from('/login')->post(route('locale.update'), ['locale' => 'en'])->assertRedirect('/login')->assertSessionHas('locale', 'en');
        $this->get('/login')->assertOk()->assertSee('Sign in to your account')->assertSee('lang="en"', false)->assertDontSee('আপনার অ্যাকাউন্টে লগইন করুন</h2>', false);
        $this->post(route('locale.update'), ['locale' => 'fr'])->assertSessionHasErrors('locale');
        $this->post(route('locale.update'), ['locale' => 'bn'])->assertSessionHas('locale', 'bn');
        $this->get('/login')->assertSee('আপনার অ্যাকাউন্টে লগইন করুন');
    }

    public function test_translation_edits_are_authorized_escaped_and_preserved_by_seeding(): void
    {
        $this->seed(TranslationSeeder::class);
        $translation = Translation::where('keyword', 'আপনার অ্যাকাউন্টে লগইন করুন')->firstOrFail();
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('admin.translations.update', $translation), ['bn' => 'নতুন শিরোনাম', 'en' => 'Updated title'])->assertForbidden();
        $user->givePermissionTo(Permission::findOrCreate('translations.edit', 'web'));
        $this->actingAs($user)->put(route('admin.translations.update', $translation), ['bn' => 'নতুন শিরোনাম', 'en' => '<img src=x onerror=alert(1)>'])->assertRedirect();
        $this->assertDatabaseHas('translations', ['id' => $translation->id, 'bn' => 'নতুন শিরোনাম']);
        $this->seed(TranslationSeeder::class);
        $this->assertSame('নতুন শিরোনাম', $translation->fresh()->bn);
        auth()->logout();
        $this->withSession(['locale' => 'en'])->get('/login')->assertSee('&lt;img', false)->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    public function test_translation_editor_requires_view_permission_and_supports_search(): void
    {
        $this->get(route('admin.translations.index'))->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('admin.translations.index'))->assertForbidden();
        $user->givePermissionTo(Permission::findOrCreate('translations.view', 'web'));
        Translation::create(['keyword' => 'Unique keyword', 'bn' => 'অনন্য শব্দ', 'en' => 'Unique translation']);
        $this->actingAs($user)->get(route('admin.translations.index', ['search' => 'Unique']))->assertOk()->assertSee('Unique translation');
        $this->put(route('admin.translations.update', Translation::first()), ['bn' => 'test', 'en' => 'test'])->assertForbidden();
    }

    public function test_empty_translations_are_rejected_and_unknown_keywords_fall_back(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('translations.edit', 'web'));
        $translation = Translation::create(['keyword' => 'Greeting', 'bn' => 'স্বাগতম', 'en' => 'Welcome']);
        $this->actingAs($user)->put(route('admin.translations.update', $translation), ['bn' => '', 'en' => ''])->assertSessionHasErrors(['bn', 'en']);
        $this->assertSame('Unknown keyword', ui('Unknown keyword'));
    }
}
