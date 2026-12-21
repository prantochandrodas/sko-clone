<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommitteeMember extends Model
{
    public const array STATUSES = [
        'active' => ['bn' => 'সক্রিয়', 'en' => 'Active'],
        'inactive' => ['bn' => 'নিষ্ক্রিয়', 'en' => 'Inactive'],
    ];

    protected $fillable = [
        'committee_id',
        'member_id',
        'committee_designation_id',
        'designation_label',
        'is_executive',
        'is_top_leader',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_executive' => 'boolean',
            'is_top_leader' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function committee(): BelongsTo
    {
        return $this->belongsTo(Committee::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class)->withoutGlobalScope('user-access');
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(CommitteeDesignation::class, 'committee_designation_id');
    }

    protected function nameBn(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->member?->name_bn);
    }

    protected function nameEn(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->member?->name_en);
    }

    protected function memberCode(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->member?->member_code);
    }

    protected function phone(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->member?->phone);
    }

    protected function email(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->member?->email);
    }

    protected function workplace(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->member?->institution ?: $this->member?->workplace);
    }

    public function displayName(): string
    {
        if (! $this->member) {
            return '—';
        }

        if (app()->getLocale() === 'en') {
            return $this->member->name_en ?: ($this->member->name_bn ?: '—');
        }

        return $this->member->name_bn ?: ($this->member->name_en ?: '—');
    }

    public function displayDesignation(): string
    {
        if ($this->designation) {
            return $this->designation->localizedName();
        }

        return $this->designation_label ?: 'সদস্য';
    }

    public function designationBadgeColor(): string
    {
        return $this->designation?->badge_color ?: 'bg-blue';
    }

    public function displayWorkplace(): string
    {
        return $this->member?->institution ?: ($this->member?->workplace ?: '—');
    }

    public function statusLabel(): string
    {
        $lang = app()->getLocale() === 'en' ? 'en' : 'bn';

        return self::STATUSES[$this->status][$lang] ?? self::STATUSES['active'][$lang];
    }

    public function photoUrl(): ?string
    {
        $path = $this->member?->photo_path;
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset($path);
    }

    /** @return array<string, mixed> */
    public function editModalPayload(): array
    {
        return [
            'name_bn' => $this->displayName(),
            'member_code' => $this->member?->member_code,
            'workplace' => $this->displayWorkplace(),
            'phone' => $this->member?->phone,
            'committee_designation_id' => $this->committee_designation_id,
            'status' => $this->status,
            'is_executive' => $this->is_executive,
            'is_top_leader' => $this->is_top_leader,
        ];
    }
}
