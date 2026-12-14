<?php

namespace App\Models;

use App\Helpers\UserAccess;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['organization_id', 'geographic_area_id', 'parent_id', 'name_bn', 'name_en', 'code', 'level', 'formed_at', 'sort_order', 'status'])]
class OrganizationUnit extends Model
{
    use HasFactory;

    public function assignedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'organization_unit_user');
    }

    protected static function booted(): void
    {
        static::addGlobalScope('user-access', function (Builder $query): void {
            UserAccess::apply($query, auth()->user());
        });
    }

    protected function casts(): array
    {
        return ['formed_at' => 'date'];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class)->withoutGlobalScope('user-access');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'geographic_area_id')->withoutGlobalScope('user-access');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id')->withoutGlobalScope('user-access');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function displayName(): string
    {
        return app()->getLocale() === 'en' ? $this->name_en : $this->name_bn;
    }
}
