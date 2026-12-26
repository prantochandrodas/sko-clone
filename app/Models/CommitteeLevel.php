<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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

    /** Levels this level reports to. */
    public function heads(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'committee_level_heads', 'committee_level_id', 'head_level_id');
    }

    /** This level and every level below it: none of them can be its head.
     * @return list<int>
     */
    public function selfAndSubordinateIds(): array
    {
        if (! $this->exists) {
            return [];
        }
        $links = $this->heads()->newPivotStatement()->get();
        $ids = [$this->id];
        for ($i = 0; $i < count($ids); $i++) {
            foreach ($links->where('head_level_id', $ids[$i]) as $link) {
                if (! in_array((int) $link->committee_level_id, $ids, true)) {
                    $ids[] = (int) $link->committee_level_id;
                }
            }
        }

        return $ids;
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
