<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommitteeDesignation extends Model
{
    public const array CATEGORIES = [
        'primary' => ['bn' => 'প্রধান পদ', 'en' => 'Primary Post', 'badge' => 'pos-primary'],
        'executive' => ['bn' => 'নির্বাহী পদ', 'en' => 'Executive Post', 'badge' => 'pos-executive'],
        'general' => ['bn' => 'সাধারণ পদ', 'en' => 'General Post', 'badge' => 'pos-general'],
    ];

    public const array BADGE_COLORS = [
        'bg-blue' => 'Blue',
        'bg-green' => 'Green',
        'bg-purple' => 'Purple',
        'bg-orange' => 'Orange',
        'bg-info' => 'Cyan / Info',
        'bg-success' => 'Success Green',
    ];

    protected $fillable = [
        'name_bn',
        'name_en',
        'category',
        'badge_color',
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

    public function members(): HasMany
    {
        return $this->hasMany(CommitteeMember::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function localizedName(): string
    {
        return app()->getLocale() === 'en'
            ? ($this->name_en ?: $this->name_bn)
            : ($this->name_bn ?: $this->name_en);
    }

    public function categoryLabel(): string
    {
        $lang = app()->getLocale() === 'en' ? 'en' : 'bn';

        return self::CATEGORIES[$this->category][$lang] ?? self::CATEGORIES['executive'][$lang];
    }

    public function categoryBadgeClass(): string
    {
        return self::CATEGORIES[$this->category]['badge'] ?? 'pos-executive';
    }
}
