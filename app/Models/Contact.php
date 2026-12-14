<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'office_title_bn',
        'office_title_en',
        'address_bn',
        'address_en',
        'contact_number',
        'member_support_number',
        'email',
        'support_email',
        'office_hours_bn',
        'office_hours_en',
        'location_title_bn',
        'location_title_en',
        'map_embed_url',
        'map_redirect_url',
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
