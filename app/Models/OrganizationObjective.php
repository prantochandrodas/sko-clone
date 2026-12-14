<?php

// app/Models/OrganizationObjective.php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationObjective extends Model
{
    protected $fillable = [
        'organization_id',
        'title_bn',
        'title_en',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function localized(string $field): ?string
    {
        $isEn = app()->getLocale() === 'en';
        $primary = $isEn ? "{$field}_en" : "{$field}_bn";
        $fallback = $isEn ? "{$field}_bn" : "{$field}_en";

        return $this->{$primary} ?: $this->{$fallback};
    }

    public function iconClass(string $default = 'fa-circle-check'): string
    {
        $icon = trim((string) $this->icon);

        if ($icon === '') {
            return 'fa-solid ' . $default;
        }

        return preg_match('/\bfa-(solid|regular|brands)\b/', $icon)
            ? $icon
            : 'fa-solid ' . $icon;
    }
}
