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

#[Fillable(['name_bn', 'name_en', 'code', 'type', 'parent_id', 'sort_order', 'status'])]
class GeographicArea extends Model
{
    use HasFactory;

    public function assignedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'geographic_area_user');
    }

    protected static function booted(): void
    {
        static::addGlobalScope('user-access', function (Builder $query): void {
            UserAccess::apply($query, auth()->user());
        });
    }

    /** Edit and delete on the geography pages must find any area, as the list shows all. */
    public function resolveRouteBinding($value, $field = null): ?self
    {
        if (request()->routeIs('admin.geography.*')) {
            return self::withoutGlobalScope('user-access')->where($field ?? $this->getRouteKeyName(), $value)->first();
        }

        return parent::resolveRouteBinding($value, $field);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id')->withoutGlobalScope('user-access');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function units(): HasMany
    {
        return $this->hasMany(OrganizationUnit::class);
    }

    public function displayName(): string
    {
        return app()->getLocale() === 'en' ? $this->name_en : $this->name_bn;
    }
}
