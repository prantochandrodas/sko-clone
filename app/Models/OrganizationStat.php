<?php

// app/Models/OrganizationStat.php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationStat extends Model
{
    protected $fillable = [
        'organization_id',
        'title_bn',
        'title_en',
        'value',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'value' => 'integer',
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

    public function objectives()
    {
        return $this->hasMany(OrganizationObjective::class);
    }
}
