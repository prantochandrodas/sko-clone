<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Number;

/** A file uploaded for one member on the Member Document Management page. */
class MemberDocument extends Model
{
    /** Types shown in the upload form (key => English label, translated with ui()). */
    public const TYPES = [
        'nid' => 'National ID (NID)',
        'birth_certificate' => 'Birth certificate',
        'passport' => 'Passport',
        'academic' => 'Educational certificate',
        'appointment' => 'Appointment letter / service certificate',
        'registration' => 'Teacher registration (NTRCA)',
        'photo' => 'Profile photo',
        'other' => 'Other document',
    ];

    public const STATUSES = ['pending', 'verified', 'rejected'];

    protected $fillable = [
        'member_id', 'document_type', 'title', 'description', 'file_path', 'original_name',
        'mime_type', 'file_size', 'status', 'uploaded_by', 'verified_by', 'verified_at',
    ];

    protected function casts(): array
    {
        return ['verified_at' => 'datetime', 'file_size' => 'integer'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->document_type] ?? 'Other document';
    }

    public function isImage(): bool
    {
        return in_array(strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'], true);
    }

    public function isPdf(): bool
    {
        return strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION)) === 'pdf';
    }

    public function url(): string
    {
        return asset($this->file_path);
    }

    public function sizeText(): string
    {
        return Number::fileSize($this->file_size, 1);
    }
}
