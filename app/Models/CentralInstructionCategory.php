<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CentralInstructionCategory extends Model
{
    use HasFactory;

    public const array BADGE_CLASSES = [
        'bg-blue' => 'Blue',
        'bg-green' => 'Green',
        'bg-purple' => 'Purple',
        'bg-orange' => 'Orange',
        'bg-teal' => 'Teal',
        'bg-red' => 'Red',
        'bg-gold' => 'Gold',
        'bg-gray' => 'Gray',
    ];

    protected $fillable = [
        'name_bn',
        'name_en',
        'badge_bn',
        'badge_en',
        'badge_class',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function instructions(): HasMany
    {
        return $this->hasMany(CentralInstruction::class);
    }

    public function localized(string $field): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'bn';
        $value = $this->{$field.'_'.$locale};

        if ($value !== null && $value !== '') {
            return (string) $value;
        }

        return (string) ($this->{$field.'_bn'} ?? $this->{$field.'_en'} ?? '');
    }

    public function badgeLabel(): string
    {
        $label = $this->localized('badge');

        return $label !== '' ? $label : $this->localized('name');
    }
}
