<?php

namespace App\Models;

use App\Helpers\SystemSettings;
use Database\Factories\SystemSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'values', 'logo_path', 'favicon_path', 'banner_path', 'membership_fee', 'updated_by'])]
class SystemSetting extends Model
{
    /** @use HasFactory<SystemSettingFactory> */
    use HasFactory;

    public const array FEATURES = [
        'membership' => 'সদস্যপদ ব্যবস্থাপনা',
        'committee' => 'কমিটি ব্যবস্থাপনা',
        'services' => 'সেবা ব্যবস্থাপনা',
        'complaints' => 'অভিযোগ ব্যবস্থাপনা',
        'events' => 'ইভেন্ট ব্যবস্থাপনা',
        'accounting' => 'ফাইন্যান্স / হিসাব',
        'notifications' => 'নোটিফিকেশন',
        'messaging' => 'ইমেইল / SMS',
        'public_website' => 'পাবলিক পোর্টাল',
    ];

    /** @return array<string, mixed> */
    public static function defaults(): array
    {
        return [
            'system_name' => 'SKO Management System',
            'short_name' => 'SKO',
            'system_email' => 'info@sko.org.bd',
            'system_phone' => '+880 1700-000000',
            'slogan_bn' => 'শিক্ষক-কর্মচারীর ঐক্য, অধিকার ও কল্যাণ',
            'slogan_en' => 'Unity, Rights & Welfare of Teachers and Employees',
            'default_organization' => 'SKO (Central)',
            'timezone' => 'Asia/Dhaka',
            'locale' => 'bn',
            'date_format' => 'd M Y',
            'time_format' => 'h:i A',
            'currency' => 'BDT',
            'website_title' => 'SKO – শিক্ষক কর্মচারী ঐক্য জোট',
            'meta_description' => '',
            'keywords' => 'SKO, শিক্ষক, কর্মচারী, ঐক্য জোট',
            'membership_prefix' => 'SKO-',
            'membership_duration' => 12,
            'renewal_reminder_days' => 30,
            'auto_approve_membership' => false,
            'registration_oath_bn' => 'আমি শপথ করে ঘোষণা করছি যে, উপরে প্রদত্ত সকল তথ্য সত্য ও সঠিক। কোনো তথ্য ভুল প্রমাণিত হলে সদস্যপদ বাতিলসহ সংগঠনের নিয়মানুযায়ী ব্যবস্থা গ্রহণে আমার কোনো আপত্তি থাকবে না।',
            'registration_oath_en' => 'I solemnly declare that all information provided above is true and correct. If any information is found to be false, I have no objection to action being taken under the organization’s rules, including cancellation of my membership.',
            'per_page' => 25,
            'default_view' => 'table',
            'log_retention_days' => 365,
            'features' => array_fill_keys(array_keys(self::FEATURES), true),
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (): void {
            app(SystemSettings::class)->forget();
        });
        static::deleted(function (): void {
            app(SystemSettings::class)->forget();
        });
    }

    public static function current(): self
    {
        return self::query()->firstWhere('key', 'general')
            ?? new self(['key' => 'general', 'values' => self::defaults()]);
    }

    /** @return array<string, mixed> */
    public function resolvedValues(): array
    {
        return [
            ...array_replace_recursive(self::defaults(), $this->values ?? []),
            'membership_fee' => (float) ($this->membership_fee ?? 0),
        ];
    }
    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['values' => 'array'];
    }
}
