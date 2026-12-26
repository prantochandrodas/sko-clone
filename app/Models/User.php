<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'name', 'name_bn', 'email', 'password', 'user_code', 'username', 'phone',
    'gender', 'birth_date', 'blood_group', 'nid', 'designation', 'address',
    'photo_path', 'organization', 'unit_level', 'unit_name', 'access_scope',
    'status', 'change_password', 'last_login_at',
])]
#[Hidden(['password', 'remember_token', 'nid'])]
class User extends Authenticatable
{
    public function member(): HasOne
    {
        return $this->hasOne(Member::class)->withoutGlobalScope('user-access');
    }

    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    public function assignedOrganizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'organization_user');
    }

    public function assignedAreas(): BelongsToMany
    {
        return $this->belongsToMany(GeographicArea::class, 'geographic_area_user');
    }

    public function assignedUnits(): BelongsToMany
    {
        return $this->belongsToMany(OrganizationUnit::class, 'organization_unit_user');
    }

    public function assignedCommittees(): BelongsToMany
    {
        return $this->belongsToMany(Committee::class, 'committee_user');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'last_login_at' => 'datetime',
            'change_password' => 'boolean',
            'nid' => 'encrypted',
        ];
    }
}
