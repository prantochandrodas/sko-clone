<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipContent extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Frontend e active data, sort order onujayi
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    // Bangla / English field ana (ekta khali thakle onnota dekhabe)
    public function localized(string $field): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'bn';
        $other = $locale === 'en' ? 'bn' : 'en';

        return (string) ($this->{$field.'_'.$locale} ?: $this->{$field.'_'.$other});
    }
}
