<?php

namespace App\Helpers;

use App\Models\Translation;
use Illuminate\Support\Facades\Schema;

class Translations
{
    public static function normalizeKeyword(string $keyword): string
    {
        if (! str_contains($keyword, '—') && ! str_contains($keyword, '।') && ! str_contains($keyword, '←') && ! str_contains($keyword, '/')) {
            return $keyword;
        }

        return trim(preg_replace('/[ \t]+/u', ' ', str_replace(['—', '।', '←', '/'], ' ', $keyword)) ?? $keyword);
    }

    public static function isExcludedKeyword(string $keyword): bool
    {
        return self::isDateOrNumberKeyword($keyword)
            || preg_match('/^(?:AB|A|B|O)[+-]$/i', trim($keyword)) === 1
            || preg_match('~<\s*/?\s*script\b~i', $keyword) === 1;
    }

    public static function isDateOrNumberKeyword(string $keyword): bool
    {
        if (preg_match('/[0-9০-৯]/u', $keyword) === 1) {
            return true;
        }

        return in_array(mb_strtolower(trim($keyword)), [
            'jan', 'january', 'feb', 'february', 'mar', 'march', 'apr', 'april', 'may', 'jun', 'june',
            'jul', 'july', 'aug', 'august', 'sep', 'sept', 'september', 'oct', 'october', 'nov', 'november', 'dec', 'december',
            'জান', 'জানু', 'জানুয়ারি', 'ফেব', 'ফেব্রু', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই',
            'আগ', 'আগস্ট', 'সেপ্ট', 'সেপ্টেম্বর', 'অক্টো', 'অক্টোবর', 'নভে', 'নভেম্বর', 'ডিসে', 'ডিসেম্বর',
        ], true);
    }

    /** @var array<string, array{bn: string, en: string}>|null */
    private ?array $dictionary = null;

    /** @return array<string, array{bn: string, en: string}> */
    public function all(): array
    {
        return $this->dictionary ??= Schema::hasTable('translations')
            ? Translation::query()->get(['keyword', 'bn', 'en'])
                ->sortBy(fn (Translation $row): int => $row->keyword === self::normalizeKeyword(trim($row->keyword)) ? 1 : 0)
                ->keyBy(fn (Translation $row): string => self::normalizeKeyword(trim($row->keyword)))
                ->map(fn (Translation $row): array => ['bn' => $row->bn, 'en' => $row->en])->all()
            : [];
    }

    /** @param array<string, string|int|float> $replace */
    public function get(string $keyword, array $replace = []): string
    {
        $text = $this->all()[self::normalizeKeyword(trim($keyword))][app()->getLocale() === 'en' ? 'en' : 'bn'] ?? $keyword;
        foreach ($replace as $key => $value) {
            $text = str_replace(':'.$key, (string) $value, $text);
        }

        return $text;
    }

    public function forget(): void
    {
        $this->dictionary = null;
    }
}
