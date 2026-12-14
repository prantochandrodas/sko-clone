<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerificationWay extends Model
{
    protected $fillable = ['title_bn', 'title_en', 'icon', 'sort_order', 'is_active'];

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
}
