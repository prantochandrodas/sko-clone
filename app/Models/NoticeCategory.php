<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NoticeCategory extends Model
{
    use HasFactory;

    public const array BADGE_CLASSES = [
        'badge-central' => 'Blue',
        'badge-committee' => 'Yellow',
        'badge-member' => 'Green',
        'badge-training' => 'Indigo',
        'badge-meeting' => 'Pink',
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

    public function notices(): HasMany
    {
        return $this->hasMany(Notice::class);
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
