<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CentralInstruction extends Model
{
    use HasFactory;

    public const array TARGET_SCOPES = [
        'central' => 'Central',
        'district' => 'District',
        'upazila' => 'Upazila',
        'associate' => 'Associate organization',
    ];

    public const array STATUSES = [
        'active' => 'Active',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'central_instruction_category_id',
        'organization_id',
        'target_scope',
        'title_bn',
        'title_en',
        'reference_no',
        'description_bn',
        'description_en',
        'file_path',
        'issued_date',
        'instruction_status',
        'is_important',
        'is_new',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'issued_date' => 'date',
            'is_important' => 'boolean',
            'is_new' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CentralInstructionCategory::class, 'central_instruction_category_id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class)->withoutGlobalScope('user-access');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereDate('issued_date', '<=', today()->toDateString());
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

    public function targetLabel(): string
    {
        if ($this->organization) {
            return app()->getLocale() === 'en'
                ? ($this->organization->name_en ?: $this->organization->name_bn)
                : $this->organization->name_bn;
        }

        return ui(self::TARGET_SCOPES[$this->target_scope] ?? 'Central');
    }
}
