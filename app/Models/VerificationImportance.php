<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerificationImportance extends Model
{
    /** color key => hex (frontend-e style="color: ..." hishebe bebohar korben) */
    public const COLORS = [
        'green' => '#16a34a',
        'blue' => '#2563eb',
        'yellow' => '#f59e0b',
        'orange' => '#ea580c',
        'red' => '#dc2626',
        'purple' => '#7c3aed',
        'teal' => '#0d9488',
        'gray' => '#6b7280',
    ];

    protected $fillable = ['title_bn', 'title_en', 'icon', 'color', 'sort_order', 'is_active'];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'bn' ? $this->title_bn : $this->title_en;
    }

    public function getColorHexAttribute(): string
    {
        return self::COLORS[$this->color] ?? self::COLORS['gray'];
    }
}
