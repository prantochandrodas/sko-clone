<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactBanner extends Model
{
    protected $fillable = [
        'title_bn',
        'title_en',
        'subtitle_bn',
        'subtitle_en',
        'banner_image',
        'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function localized(string $field): ?string
    {
        $primary = app()->getLocale() === 'bn' ? 'bn' : 'en';
        $fallback = $primary === 'bn' ? 'en' : 'bn';

        return $this->{"{$field}_{$primary}"} ?: $this->{"{$field}_{$fallback}"};
    }
}
