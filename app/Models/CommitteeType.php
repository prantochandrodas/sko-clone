<?php

// app/Models/CommitteeType.php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommitteeType extends Model
{
    protected $fillable = [
        'name_bn',
        'name_en',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function committees(): HasMany
    {
        return $this->hasMany(Committee::class);
    }
    public function localizedName(): string
    {
        return app()->getLocale() === 'en'
            ? ($this->name_en ?: $this->name_bn)
            : ($this->name_bn ?: $this->name_en);
    }
}
