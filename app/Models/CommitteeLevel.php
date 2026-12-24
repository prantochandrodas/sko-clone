<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommitteeLevel extends Model
{
    public const array BADGE_COLORS = [
        'level-central' => 'Green (Central)',
        'level-division' => 'Purple (Division)',
        'level-district' => 'Blue (District)',
        'level-metropolitan' => 'Cyan (Metropolitan)',
        'level-upazila' => 'Teal (Upazila/Thana)',
    ];

    protected $fillable = [
        'name_bn',
        'name_en',
        'code',
        'badge_color',
        'membership_charge',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'membership_charge' => 'decimal:2',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function committees(): HasMany
    {
        return $this->hasMany(Committee::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function localizedName(): string
    {
        return app()->getLocale() === 'en'
            ? ($this->name_en ?: $this->name_bn)
            : ($this->name_bn ?: $this->name_en);
    }

    public function icon(): string
    {
        return match ($this->code) {
            'central' => 'fa-solid fa-sitemap',
            'division' => 'fa-solid fa-building',
            'district' => 'fa-solid fa-map-location-dot',
            'metropolitan' => 'fa-solid fa-city',
            'upazila' => 'fa-solid fa-network-wired',
            'local' => 'fa-solid fa-house-laptop',
            default => 'fa-solid fa-sitemap',
        };
    }
}
