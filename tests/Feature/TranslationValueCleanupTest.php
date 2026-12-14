<?php

namespace Tests\Feature;

use App\Helpers\Translations;
use App\Models\Translation;
use Database\Seeders\TranslationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TranslationValueCleanupTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeding_removes_numeric_dates_months_and_ids_but_preserves_interface_labels(): void
    {
        $removed = ['০৯ নভে, ২০২৬', '11 Nov, 2026 10:24 AM', '১,২৪৬ জন', '48,762', 'MEM-2026-08451', 'Jan', 'নভেম্বর', 'At least 8 characters'];
        foreach ($removed as $keyword) {
            Translation::create(['keyword' => $keyword, 'bn' => 'পুরোনো', 'en' => 'Old']);
        }
        $label = Translation::create(['keyword' => 'Birth date', 'bn' => 'জন্মদিন', 'en' => 'Custom birth date']);
        $this->seed(TranslationSeeder::class);
        foreach ($removed as $keyword) {
            $this->assertDatabaseMissing('translations', ['keyword' => $keyword]);
        }
        $this->assertSame('Custom birth date', $label->fresh()->en);
        $this->assertDatabaseHas('translations', ['keyword' => 'Date']);
        $this->assertDatabaseHas('translations', ['keyword' => 'At least :count characters']);
        $this->assertFalse(Translation::query()->pluck('keyword')->contains(fn (string $keyword): bool => Translations::isDateOrNumberKeyword($keyword)));
        $this->seed(TranslationSeeder::class);
        foreach ($removed as $keyword) {
            $this->assertDatabaseMissing('translations', ['keyword' => $keyword]);
        }
    }

    public function test_numbers_and_numeric_help_text_are_formatted_without_numeric_keywords(): void
    {
        $this->seed(TranslationSeeder::class);
        app()->setLocale('en');
        $this->assertSame('1,246', system_number(1246));
        $this->assertSame('At least 8 characters', ui('At least :count characters', ['count' => system_number(8)]));
        app()->setLocale('bn');
        $this->assertSame('১,২৪৬', system_number(1246));
        $this->assertSame('কমপক্ষে ৮ অক্ষর', ui('At least :count characters', ['count' => system_number(8)]));
    }

    public function test_punctuation_is_removed_and_duplicate_keywords_keep_existing_edits(): void
    {
        Translation::create(['keyword' => '—', 'bn' => '—', 'en' => '—']);
        Translation::create(['keyword' => '।', 'bn' => '।', 'en' => '।']);
        Translation::create(['keyword' => ' — ডেমো অ্যাকশন', 'bn' => ' — ডেমো অ্যাকশন', 'en' => ' — demo action']);
        $canonical = Translation::create(['keyword' => 'ডেমো অ্যাকশন', 'bn' => 'নিজস্ব ডেমো', 'en' => 'Custom demo']);
        $sentence = Translation::create(['keyword' => '। পরিবর্তন সংরক্ষণ করলে তাঁদের অনুমতি হালনাগাদ হবে।', 'bn' => '। নিজস্ব বিবরণ।', 'en' => '. Custom description.']);

        $this->seed(TranslationSeeder::class);

        $this->assertDatabaseMissing('translations', ['keyword' => '—']);
        $this->assertDatabaseMissing('translations', ['keyword' => '।']);
        $this->assertDatabaseMissing('translations', ['keyword' => ' — ডেমো অ্যাকশন']);
        $this->assertSame('Custom demo', $canonical->fresh()->en);
        $this->assertSame('পরিবর্তন সংরক্ষণ করলে তাঁদের অনুমতি হালনাগাদ হবে', $sentence->fresh()->keyword);
        $this->assertSame('নিজস্ব বিবরণ', $sentence->fresh()->bn);
        $this->assertSame('Custom description.', $sentence->fresh()->en);
        app()->setLocale('en');
        $this->assertSame('Custom demo', ui('— ডেমো অ্যাকশন'));
        $this->assertSame('Custom description.', ui('। পরিবর্তন সংরক্ষণ করলে তাঁদের অনুমতি হালনাগাদ হবে।'));
        $this->assertSame(1, Translation::where('keyword', 'ডেমো অ্যাকশন')->count());

        $this->seed(TranslationSeeder::class);

        $this->assertSame('Custom demo', $canonical->fresh()->en);
        $this->assertFalse(Translation::query()->get()->contains(fn (Translation $translation): bool => preg_match('/[—।]/u', $translation->keyword.$translation->bn.$translation->en) === 1));
    }

    public function test_script_fragments_blood_group_values_and_navigation_marks_are_removed(): void
    {
        $script = '<script>window.systemSettings = {{ $systemSettingsJson }};</script> <script src="{{ asset(';
        $removed = [$script, 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', '←', '/'];
        foreach ($removed as $keyword) {
            Translation::create(['keyword' => $keyword, 'bn' => $keyword, 'en' => $keyword]);
        }
        Translation::create(['keyword' => '← হোমে ফিরে যান', 'bn' => '← হোমে ফিরে যান', 'en' => '← Back to home']);
        Translation::create(['keyword' => '/ Settings', 'bn' => '/ সেটিংস', 'en' => '/ Settings']);
        $canonical = Translation::create(['keyword' => 'Settings', 'bn' => 'নিজস্ব সেটিংস', 'en' => 'Custom settings']);

        $this->seed(TranslationSeeder::class);

        foreach ($removed as $keyword) {
            $this->assertDatabaseMissing('translations', ['keyword' => $keyword]);
        }
        $this->assertDatabaseHas('translations', ['keyword' => 'হোমে ফিরে যান', 'en' => 'Back to home']);
        $this->assertDatabaseHas('translations', ['keyword' => 'Blood group']);
        $this->assertSame('Custom settings', $canonical->fresh()->en);
        app()->setLocale('en');
        $this->assertSame('Custom settings', ui('/ Settings'));
        $this->assertSame('Back to home', ui('← হোমে ফিরে যান'));
        $this->assertSame('A+', ui('A+'));

        $this->seed(TranslationSeeder::class);

        $this->assertFalse(Translation::query()->get()->contains(fn (Translation $translation): bool => Translations::isExcludedKeyword($translation->keyword) || str_contains($translation->keyword, '/') || str_contains($translation->keyword, '←')));
    }
}
