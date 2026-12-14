<?php

namespace Tests\Feature;

use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LocalizedDateTimeTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_bangla_date_time_helpers_translate_names_periods_and_digits(): void
    {
        SystemSetting::factory()->create(['values' => [...SystemSetting::defaults(), 'timezone' => 'Asia/Dhaka', 'date_format' => 'l, d F Y', 'time_format' => 'h:i A']]);
        app()->setLocale('bn');
        $this->assertSame('মঙ্গলবার, ১৭ নভেম্বর ২০২৬', translate_date('2026-11-17'));
        $this->assertSame('মঙ্গলবার, ১৭ নভেম্বর ২০২৬ ১০:৩০ দুপুর', translate_datetime('2026-11-17T04:30:00Z'));
        $this->assertSame('১০:৩০ দুপুর', translate_time('2026-11-17T04:30:00Z'));
        $this->assertSame(translate_date('2026-11-17'), system_date('2026-11-17'));
        $this->assertSame(translate_datetime('2026-11-17T04:30:00Z'), system_datetime('2026-11-17T04:30:00Z'));
    }

    public function test_english_custom_format_and_explicit_locale_override_are_supported(): void
    {
        app()->setLocale('bn');
        $this->assertSame('17 November 2026', translate_date('2026-11-17', 'd F Y', 'en'));
        $this->assertSame('2026-11-17 10:30', translate_datetime('2026-11-17T04:30:00Z', 'Y-m-d H:i', 'en'));
        $this->assertSame('04:30 PM', translate_time('2026-11-17 10:30:00 UTC', null, 'en'));
        $this->assertSame('bn', app()->getLocale());
    }

    public function test_timezone_conversion_preserves_date_only_values_and_does_not_mutate_objects(): void
    {
        SystemSetting::factory()->create(['values' => [...SystemSetting::defaults(), 'timezone' => 'America/Los_Angeles', 'date_format' => 'Y-m-d', 'time_format' => 'H:i']]);
        app()->setLocale('en');
        $this->assertSame('2026-11-17', translate_date('2026-11-17'));
        $this->assertSame('2026-11-16 17:30', translate_datetime('2026-11-17T01:30:00Z'));
        $source = Carbon::parse('2026-11-17 01:30:00', 'UTC');
        $this->assertSame('2026-11-16 17:30', translate_datetime($source));
        $this->assertSame('UTC', $source->getTimezone()->getName());
        $this->assertSame('2026-11-17 01:30:00', $source->format('Y-m-d H:i:s'));
    }

    public function test_null_and_empty_values_return_the_empty_display_marker(): void
    {
        foreach ([null, '', '   '] as $value) {
            $this->assertSame('—', translate_date($value));
            $this->assertSame('—', translate_datetime($value));
            $this->assertSame('—', translate_time($value));
        }
    }
}
