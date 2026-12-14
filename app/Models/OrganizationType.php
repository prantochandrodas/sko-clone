<?php

namespace App\Models;

use Database\Factories\OrganizationTypeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name_bn', 'name_en', 'description_bn', 'description_en'])]
class OrganizationType extends Model
{
    /** @use HasFactory<OrganizationTypeFactory> */
    use HasFactory;

    public function organizations(): HasMany
    {
        return $this->hasMany(Organization::class, 'type', 'code');
    }

    public function displayName(): string
    {
        return app()->getLocale() === 'en' ? $this->name_en : $this->name_bn;
    }
}
