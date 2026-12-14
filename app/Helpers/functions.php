<?php

use App\Helpers\MembershipTypes;
use App\Helpers\SystemSettings;
use App\Helpers\Translations;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Pagination\LengthAwarePaginator;

/** @param array<string, string|int|float> $replace */
function ui(string $keyword, array $replace = []): string
{
    return app(Translations::class)->get($keyword, $replace);
}

function membership_type_name(?string $code): string
{
    return app(MembershipTypes::class)->name($code);
}

function system_number(int|float $number, int $decimals = 0): string
{
    $formatted = number_format($number, $decimals);

    return app()->getLocale() === 'bn'
        ? strtr($formatted, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'])
        : $formatted;
}
if (! function_exists('system_year')) {
    function system_year(int|string $year): string
    {
        $year = (string) $year;

        return app()->getLocale() === 'bn'
            ? strtr($year, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'])
            : $year;
    }
}
/** @return array<string, mixed> */
function system_settings(): array
{
    return app(SystemSettings::class)->all();
}

function system_setting(string $key, mixed $default = null): mixed
{
    return app(SystemSettings::class)->get($key, $default);
}

/** @return array{logo_url: ?string, favicon_url: string, banner_url: ?string} */
function system_branding(): array
{
    $settings = system_settings();

    return [
        'logo_url' => $settings['logo_path'] ? asset($settings['logo_path']) : null,
        'favicon_url' => asset($settings['favicon_path'] ?: 'favicon.ico'),
        'banner_url' => $settings['banner_path'] ? asset($settings['banner_path']) : null,
    ];
}

function system_feature_enabled(string $feature): bool
{
    return (bool) system_setting('features.'.$feature, false);
}

function system_per_page(): int
{
    $perPage = (int) system_setting('per_page', 25);

    return in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 25;
}

function pagination_per_page(): int
{
    $values = request()->validate([
        'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
        'page' => ['nullable', 'integer', 'min:1'],
    ]);

    return (int) ($values['per_page'] ?? system_per_page());
}

/** @return array<string, mixed> */
function pagination_query(): array
{
    return request()->except(['page', 'view_member', '_token', '_method']);
}

/** @return array<string, string|int|float|bool> */
function pagination_fields(array $values, string $prefix = ''): array
{
    $fields = [];
    foreach ($values as $key => $value) {
        $name = $prefix === '' ? (string) $key : $prefix.'['.$key.']';
        if (is_array($value)) {
            $fields = [...$fields, ...pagination_fields($value, $name)];
        } elseif (is_scalar($value)) {
            $fields[$name] = $value;
        }
    }

    return $fields;
}

function pagination_links(LengthAwarePaginator $paginator, ?string $fragment = null): Htmlable
{
    $paginator->appends(pagination_query());
    if ($fragment !== null) {
        $paginator->fragment($fragment);
    }

    return $paginator->links('partials.pagination');
}

function system_now(): CarbonImmutable
{
    return CarbonImmutable::now(system_setting('timezone', 'Asia/Dhaka'));
}

function system_date(DateTimeInterface|string|null $value): string
{
    return translate_date($value);
}

function system_datetime(DateTimeInterface|string|null $value, bool $withTime = true): string
{
    return $withTime ? translate_datetime($value) : translate_date($value);
}

function translate_date(DateTimeInterface|string|null $value, ?string $format = null, ?string $locale = null): string
{
    return translate_datetime($value, $format ?? system_setting('date_format', 'd M Y'), $locale);
}

function translate_time(DateTimeInterface|string|null $value, ?string $format = null, ?string $locale = null): string
{
    return translate_datetime($value, $format ?? system_setting('time_format', 'h:i A'), $locale);
}

function translate_datetime(DateTimeInterface|string|null $value, ?string $format = null, ?string $locale = null): string
{
    if ($value === null || (is_string($value) && trim($value) === '')) {
        return '—';
    }

    $timezone = system_setting('timezone', 'Asia/Dhaka');
    $inputTimezone = is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1
        ? $timezone
        : config('app.timezone', 'UTC');
    $date = $value instanceof DateTimeInterface
        ? CarbonImmutable::instance($value)
        : CarbonImmutable::parse($value, $inputTimezone);
    $locale ??= app()->getLocale();
    $format ??= system_setting('date_format', 'd M Y').' '.system_setting('time_format', 'h:i A');
    $formatted = $date->setTimezone($timezone)->locale($locale)->translatedFormat($format);

    return $locale === 'bn'
        ? strtr($formatted, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'])
        : $formatted;
}

function system_money(int|float $amount, int $decimals = 2, ?string $locale = null): string
{
    $currency = system_setting('currency', 'BDT');
    $symbol = ['BDT' => '৳', 'USD' => '$', 'EUR' => '€'][$currency] ?? $currency;
    $number = number_format($amount, $decimals);

    if (($locale ?? system_setting('locale')) === 'bn') {
        $number = strtr($number, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']);
    }

    return $symbol.' '.$number;
}
