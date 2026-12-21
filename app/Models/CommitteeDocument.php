<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommitteeDocument extends Model
{
    public const array TYPES = [
        'approval_letter' => ['bn' => 'কমিটির অনুমোদনপত্র', 'en' => 'Approval Letter'],
        'member_list' => ['bn' => 'কমিটির পূর্ণাঙ্গ তালিকা', 'en' => 'Full Member List'],
        'responsibilities' => ['bn' => 'দায়িত্ব ও কার্যপরিধি', 'en' => 'Responsibilities & Scope'],
        'proposal' => ['bn' => 'কমিটি গঠনের প্রস্তাব', 'en' => 'Formation Proposal'],
        'notice' => ['bn' => 'কমিটির বিজ্ঞপ্তি', 'en' => 'Committee Notice'],
        'other' => ['bn' => 'অন্যান্য নথি', 'en' => 'Other Document'],
    ];

    protected $fillable = [
        'committee_id',
        'title',
        'document_type',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
        ];
    }

    public function committee(): BelongsTo
    {
        return $this->belongsTo(Committee::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function typeLabel(): string
    {
        $lang = app()->getLocale() === 'en' ? 'en' : 'bn';

        return self::TYPES[$this->document_type][$lang] ?? self::TYPES['other'][$lang];
    }

    public function isImage(): bool
    {
        $mime = strtolower((string) $this->mime_type);
        $ext = strtolower(pathinfo((string) $this->file_path, PATHINFO_EXTENSION));

        return str_starts_with($mime, 'image/') || in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
    }

    public function isPdf(): bool
    {
        $mime = strtolower((string) $this->mime_type);
        $ext = strtolower(pathinfo((string) $this->file_path, PATHINFO_EXTENSION));

        return $mime === 'application/pdf' || $ext === 'pdf';
    }

    public function humanSize(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1).' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0).' KB';
        }

        return $bytes.' B';
    }
}
