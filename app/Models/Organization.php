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
use Illuminate\Support\Str;

#[Fillable(['name_bn', 'name_en', 'acronym', 'code', 'slug', 'type', 'established_at', 'registration_number', 'address', 'description_bn', 'description_en', 'email', 'phone', 'website', 'logo_path', 'status', 'show_on_website', 'settings', 'status_history'])]
class Organization extends Model
{
    public const array STATUSES = ['active', 'pending', 'suspended', 'inactive', 'archived'];

    public const array SETTING_KEYS = ['online_registration', 'auto_id_card', 'online_renewal', 'notifications'];

    use HasFactory;

    public function assignedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'organization_user');
    }

    protected static function booted(): void
    {
        static::saving(function (Organization $organization): void {
            if (filled($organization->slug)) {
                return;
            }

            $baseSlug = Str::slug($organization->name_en) ?: (Str::slug($organization->code) ?: 'organization');
            $slug = $baseSlug;
            $suffix = 2;

            while (static::withoutGlobalScope('user-access')
                ->where('slug', $slug)
                ->when($organization->exists, fn (Builder $query) => $query->whereKeyNot($organization->getKey()))
                ->exists()) {
                $slug = $baseSlug.'-'.$suffix;
                $suffix++;
            }

            $organization->slug = $slug;
        });

        static::addGlobalScope('user-access', function (Builder $query): void {
            UserAccess::apply($query, auth()->user());
        });
    }

    protected function casts(): array
    {
        return ['established_at' => 'date', 'show_on_website' => 'boolean', 'settings' => 'array', 'status_history' => 'array'];
    }

    public function units(): HasMany
    {
        return $this->hasMany(OrganizationUnit::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'member_organization')
            ->withoutGlobalScope('user-access')
            ->withPivot(['member_type', 'application_status'])
            ->withTimestamps();
    }

    public function organizationType(): BelongsTo
    {
        return $this->belongsTo(OrganizationType::class, 'type', 'code');
    }

    public function displayName(): string
    {
        return app()->getLocale() === 'en' ? $this->name_en : $this->name_bn;
    }

    public function localizedDescription(): string
    {
        return app()->getLocale() === 'en'
            ? (string) ($this->description_en ?: $this->description_bn)
            : (string) ($this->description_bn ?: $this->description_en);
    }
}
