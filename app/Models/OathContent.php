<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class OathContent extends Model
{
    protected $fillable = [
        'content_key',
        'group_name',
        'content_bn',
        'content_en',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function localized(): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'bn';

        return (string) ($this->{'content_'.$locale} ?: $this->content_bn ?: $this->content_en);
    }
}
