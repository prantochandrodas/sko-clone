<?php

namespace App\Models;

use App\Helpers\MembershipTypes;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'code',
    'name_bn',
    'name_en',
    'subtitle_bn',
    'subtitle_en',
    'icon',
    'color_class',
    'sort_order',
    'is_active',
])]
class MembershipType extends Model
{
    use HasFactory;

    public const COLOR_CLASSES = PublicationCategory::COLOR_CLASSES;

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn() => app(MembershipTypes::class)->forget());
        static::deleted(fn() => app(MembershipTypes::class)->forget());
    }

    public function displayName(): string
    {
        return app()->getLocale() === 'en' ? $this->name_en : $this->name_bn;
    }

    public function localized(string $field): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'bn';
        $other = $locale === 'en' ? 'bn' : 'en';

        return (string) ($this->{$field . '_' . $locale} ?: $this->{$field . '_' . $other} ?: '');
    }
}
