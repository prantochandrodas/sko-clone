<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PublicationCategory extends Model
{
    use HasFactory;

    public const array COLOR_CLASSES = [
        'bg-blue' => 'Blue',
        'bg-purple' => 'Purple',
        'bg-green' => 'Green',
        'bg-orange' => 'Orange',
        'bg-red' => 'Red',
        'bg-indigo' => 'Indigo',
    ];

    protected $fillable = [
        'name_bn',
        'name_en',
        'icon',
        'color_class',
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

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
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
}
