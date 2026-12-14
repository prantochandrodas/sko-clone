<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    public const STATUS_UPCOMING = 'upcoming';

    public const STATUS_ONGOING = 'ongoing';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'title_bn',
        'title_en',
        'subtitle_bn',
        'subtitle_en',
        'description_bn',
        'description_en',
        'location_bn',
        'location_en',
        'image_path',
        'link',
        'event_date',
        'end_date',
        'event_time',
        'is_featured',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'end_date' => 'date',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('event_date', '>', today()->toDateString());
    }

    public function scopeOngoing(Builder $query): Builder
    {
        $today = today()->toDateString();

        return $query->whereDate('event_date', '<=', $today)
            ->whereRaw('COALESCE(end_date, event_date) >= ?', [$today]);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->whereRaw('COALESCE(end_date, event_date) < ?', [today()->toDateString()]);
    }

    public function lastDate()
    {
        return $this->end_date ?? $this->event_date;
    }

    public function status(): string
    {
        $today = today();

        if ($this->event_date->gt($today)) {
            return self::STATUS_UPCOMING;
        }

        return $this->lastDate()->lt($today) ? self::STATUS_COMPLETED : self::STATUS_ONGOING;
    }

    public function statusLabel(): string
    {
        return ui(match ($this->status()) {
            self::STATUS_UPCOMING => 'Upcoming',
            self::STATUS_ONGOING => 'Ongoing',
            default => 'Completed',
        });
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status()) {
            self::STATUS_UPCOMING => 'badge-upcoming',
            self::STATUS_ONGOING => 'badge-info',
            default => 'badge-success',
        };
    }

    public function dateRangeLabel(): string
    {
        if ($this->end_date && ! $this->end_date->isSameDay($this->event_date)) {
            return system_date($this->event_date).' – '.system_date($this->end_date);
        }

        return system_date($this->event_date);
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
}
