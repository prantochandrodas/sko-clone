<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'publication_category_id',
        'title_bn',
        'title_en',
        'subtitle_bn',
        'subtitle_en',
        'description_bn',
        'description_en',
        'issue_info_bn',
        'issue_info_en',
        'cover_image_path',
        'file_path',
        'file_size_label',
        'published_date',
        'download_count',
        'is_featured',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'published_date' => 'date',
            'download_count' => 'integer',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PublicationCategory::class, 'publication_category_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereDate('published_date', '<=', today()->toDateString());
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

    public function safeDescription(): string
    {
        $html = $this->localized('description');
        if ($html === '') {
            return '';
        }

        $cleaned = preg_replace('~<(script|style|iframe|object|embed|form)\b[^>]*>.*?</\1>~is', '', $html) ?? $html;
        $allowedTags = '<p><br><b><strong><i><em><u><s><ul><ol><li><h1><h2><h3><h4><h5><h6><blockquote><a><img><table><thead><tbody><tr><th><td><hr><span><div>';
        $cleaned = strip_tags($cleaned, $allowedTags);

        $cleaned = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $cleaned) ?? $cleaned;
        $cleaned = preg_replace('/\b(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript|data):.*?\2/i', '$1="#"', $cleaned) ?? $cleaned;

        return $cleaned;
    }

    public function localizedFileSize(): string
    {
        $label = (string) ($this->file_size_label ?? '');
        if ($label === '') {
            return '';
        }

        return app()->getLocale() === 'bn'
            ? strtr($label, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'])
            : $label;
    }
}
