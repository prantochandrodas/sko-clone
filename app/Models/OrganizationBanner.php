<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationBanner extends Model
{
    protected $fillable = [
        'title_bn',
        'title_en',
        'subtitle_bn',
        'subtitle_en',
        'banner_image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];


    public function localized(string $field): ?string
    {
        $primary = app()->getLocale() === 'en' ? "{$field}_en" : "{$field}_bn";
        $fallback = app()->getLocale() === 'en' ? "{$field}_bn" : "{$field}_en";

        return $this->{$primary} ?: $this->{$fallback};
    }
}
