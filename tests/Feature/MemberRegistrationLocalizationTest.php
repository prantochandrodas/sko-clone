<?php

namespace Tests\Feature;

use App\Models\Translation;
use Database\Seeders\TranslationSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class MemberRegistrationLocalizationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_english_registration_has_no_untranslated_bangla_ui_text(): void
    {
        $this->seed(TranslationSeeder::class);

        $response = $this->withSession(['locale' => 'en'])->get(route('frontend.registration'))->assertOk()
            ->assertSee('Member registration form')->assertSee('Important instructions')
            ->assertSee('Membership card (sample)')->assertSee('No file selected')
            ->assertSee('NID number must contain 10, 13 or 17 digits')
            ->assertSee('Open menu')->assertSee('Add more');
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
        $xpath = new DOMXPath($document);
        foreach ($xpath->query('//script|//style|//button[@lang="bn"]') as $node) {
            $node->parentNode->removeChild($node);
        }
        $this->assertDoesNotMatchRegularExpression('/[\x{0980}-\x{09ff}]/u', $document->textContent);
    }

    public function test_bangla_registration_uses_bangla_labels_and_number_placeholders(): void
    {
        $this->seed(TranslationSeeder::class);

        $this->withSession(['locale' => 'bn'])->get(route('frontend.registration'))->assertOk()
            ->assertSee('সদস্য নিবন্ধন ফরম')->assertSee('গুরুত্বপূর্ণ নির্দেশনা')
            ->assertSee('NID নম্বর অবশ্যই ১০, ১৩ অথবা ১৭ সংখ্যার হতে হবে')
            ->assertSee('কোনো ফাইল নির্বাচন করা হয়নি');
    }

    public function test_switching_language_returns_to_the_translated_registration_page(): void
    {
        $this->seed(TranslationSeeder::class);

        $this->from(route('frontend.registration'))->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect(route('frontend.registration'))->assertSessionHas('locale', 'en');
        $this->get(route('frontend.registration'))->assertOk()->assertSee('Personal information')->assertSee('Choose file');
    }

    public function test_registration_translation_edits_survive_reseeding(): void
    {
        $this->seed(TranslationSeeder::class);
        Translation::where('keyword', 'সদস্য নিবন্ধন ফরম')->firstOrFail()->update(['en' => 'Apply for teacher membership']);
        $this->seed(TranslationSeeder::class);

        $this->withSession(['locale' => 'en'])->get(route('frontend.registration'))->assertOk()->assertSee('Apply for teacher membership');
    }

    #[TestWith(['en', 'Full name (English) is required'])]
    #[TestWith(['bn', 'পূর্ণ নাম (ইংরেজি) আবশ্যক'])]
    public function test_registration_validation_messages_follow_the_selected_language(string $locale, string $message): void
    {
        $this->seed(TranslationSeeder::class);

        $this->withSession(['locale' => $locale])->post(route('frontend.registration.store'), [])
            ->assertSessionHasErrors(['name_en' => $message]);
    }

    public function test_legacy_keyword_whitespace_does_not_hide_a_saved_translation(): void
    {
        $this->seed(TranslationSeeder::class);
        Translation::whereIn('keyword', ['নমুনা', 'নমুনা '])->delete();
        Translation::create(['keyword' => 'নমুনা ', 'bn' => 'নমুনা', 'en' => 'Sample preview']);

        $this->withSession(['locale' => 'en'])->get(route('frontend.registration'))
            ->assertOk()->assertSee('id="pvMember">Sample preview', false);
    }

    public function test_canonical_keyword_edits_take_priority_over_legacy_duplicates(): void
    {
        $this->seed(TranslationSeeder::class);
        Translation::where('keyword', 'নমুনা')->firstOrFail()->update(['en' => 'Canonical sample']);
        Translation::updateOrCreate(['keyword' => 'নমুনা '], ['bn' => 'নমুনা', 'en' => 'Legacy sample']);

        $this->withSession(['locale' => 'en'])->get(route('frontend.registration'))
            ->assertOk()->assertSee('id="pvMember">Canonical sample', false);
    }
}
