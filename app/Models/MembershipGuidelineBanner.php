<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipGuidelineBanner extends Model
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
        if (app()->getLocale() === 'en') {
            return $this->{$field . '_en'} ?: $this->{$field . '_bn'};
        }

        return $this->{$field . '_bn'} ?: $this->{$field . '_en'};
    }
}
