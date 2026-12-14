<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipGuideline extends Model
{
    use HasFactory;

    public const array SECTIONS = [
        'type' => 'Membership types',
        'eligibility' => 'Eligibility criteria',
        'document' => 'Required documents',
        'fee' => 'Membership fees',
        'fee_note' => 'Fee notice',
        'responsibility' => 'Responsibilities and duties',
        'step' => 'Registration steps',
        'instruction' => 'Important instructions',
        'cta' => 'Join now CTA',
    ];

    public const array COLOR_CLASSES = [
        'bg-blue-light' => 'Blue',
        'bg-green-light' => 'Green',
        'bg-orange-light' => 'Orange',
        'bg-purple-light' => 'Purple',
        'bg-teal-light' => 'Teal',
        'bg-pink-light' => 'Pink',
    ];

    protected $fillable = [
        'section',
        'title_bn',
        'title_en',
        'subtitle_bn',
        'subtitle_en',
        'description_bn',
        'description_en',
        'icon',
        'color_class',
        'button_text_bn',
        'button_text_en',
        'link',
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
