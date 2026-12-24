<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Committee extends Model
{
    public const array STATUSES = [
        'current' => 'Current',
        'former' => 'Former',
        'expired' => 'Expired',
    ];

    public const array APPROVAL_STATUSES = [
        'pending' => ['bn' => 'অপেক্ষমাণ', 'en' => 'Pending', 'badge' => 'approval-pending'],
        'approved' => ['bn' => 'অনুমোদিত', 'en' => 'Approved', 'badge' => 'approval-approved'],
        'rejected' => ['bn' => 'প্রত্যাখ্যাত', 'en' => 'Rejected', 'badge' => 'approval-rejected'],
    ];

    protected $fillable = [
        'organization_id',
        'committee_type_id',
        'committee_level_id',
        'division_id',
        'district_id',
        'upazila_id',
        'metropolitan_id',
        'name_bn',
        'name_en',
        'slug',
        'tenure_bn',
        'tenure_en',
        'start_date',
        'end_date',
        'committee_status',
        'approval_status',
        'approval_no',
        'approved_by',
        'approved_at',
        'approval_note',
        'reference_no',
        'description_bn',
        'description_en',
        'office_address',
        'contact_phone',
        'contact_email',
        'contact_website',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'approved_at' => 'datetime',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class)->withoutGlobalScope('user-access');
    }

    public function committeeType(): BelongsTo
    {
        return $this->belongsTo(CommitteeType::class);
    }

    public function committeeLevel(): BelongsTo
    {
        return $this->belongsTo(CommitteeLevel::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'division_id')->withoutGlobalScope('user-access');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'district_id')->withoutGlobalScope('user-access');
    }

    public function upazila(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'upazila_id')->withoutGlobalScope('user-access');
    }

    public function metropolitan(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'metropolitan_id')->withoutGlobalScope('user-access');
    }

    public function committeeMembers(): HasMany
    {
        return $this->hasMany(CommitteeMember::class)->orderBy('sort_order')->orderBy('id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CommitteeDocument::class)->latest();
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('approval_status'), 'approved');
    }

    public function scopeWithEffectiveStatus(Builder $query, string $status): Builder
    {
        $statusColumn = $this->qualifyColumn('committee_status');
        $endDateColumn = $this->qualifyColumn('end_date');

        return match ($status) {
            'former' => $query->where($statusColumn, 'former'),
            'expired' => $query->where($statusColumn, '!=', 'former')
                ->where(function (Builder $sub) use ($statusColumn, $endDateColumn): void {
                    $sub->where($statusColumn, 'expired')
                        ->orWhereDate($endDateColumn, '<', today());
                }),
            default => $query->whereNotIn($statusColumn, ['former', 'expired'])
                ->where(function (Builder $sub) use ($endDateColumn): void {
                    $sub->whereNull($endDateColumn)
                        ->orWhereDate($endDateColumn, '>=', today());
                }),
        };
    }

    public function scopeFormerOrExpired(Builder $query): Builder
    {
        $statusColumn = $this->qualifyColumn('committee_status');
        $endDateColumn = $this->qualifyColumn('end_date');

        return $query->where(function (Builder $sub) use ($statusColumn, $endDateColumn): void {
            $sub->whereIn($statusColumn, ['former', 'expired'])
                ->orWhereDate($endDateColumn, '<', today());
        });
    }

    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    public function approvalLabel(): string
    {
        $status = $this->approval_status ?: 'pending';
        $lang = app()->getLocale() === 'en' ? 'en' : 'bn';

        return self::APPROVAL_STATUSES[$status][$lang] ?? self::APPROVAL_STATUSES['pending'][$lang];
    }

    public function approvalBadgeClass(): string
    {
        $status = $this->approval_status ?: 'pending';

        return self::APPROVAL_STATUSES[$status]['badge'] ?? 'approval-pending';
    }

    public function localized(string $field): ?string
    {
        $isEn = app()->getLocale() === 'en';
        $primary = $isEn ? "{$field}_en" : "{$field}_bn";
        $fallback = $isEn ? "{$field}_bn" : "{$field}_en";

        return $this->{$primary} ?: $this->{$fallback};
    }

    public function displayNameWithOrganization(?string $locale = null): string
    {
        $isEn = ($locale ?? app()->getLocale()) === 'en';
        $name = trim((string) ($isEn ? ($this->name_en ?: $this->name_bn) : ($this->name_bn ?: $this->name_en)));
        $orgName = trim((string) ($isEn ? ($this->organization?->name_en ?: $this->organization?->name_bn) : ($this->organization?->name_bn ?: $this->organization?->name_en)));

        if ($orgName !== '' && $name !== '' && ! str_contains($name, $orgName)) {
            return $name.' ('.$orgName.')';
        }

        return $name !== '' ? $name : ($orgName !== '' ? $orgName : '—');
    }

    public function localizedTenure(): string
    {
        if ($this->start_date && $this->end_date) {
            $start = system_year($this->start_date->format('Y'));
            $end = system_year($this->end_date->format('Y'));

            return $start.' - '.$end;
        }

        if ($this->start_date) {
            return system_year($this->start_date->format('Y'));
        }

        if ($this->end_date) {
            return system_year($this->end_date->format('Y'));
        }

        $explicit = $this->localized('tenure');
        if ($explicit !== null && $explicit !== '') {
            return $explicit;
        }

        return '—';
    }

    public function organizationDisplayName(): string
    {
        if (! $this->organization) {
            return '—';
        }

        $name = $this->organization->displayName();
        if ($this->organization->acronym) {
            return $name.' ('.$this->organization->acronym.')';
        }

        return $name;
    }

    public function levelLabel(): string
    {
        if ($this->committeeLevel) {
            return $this->committeeLevel->localizedName();
        }

        return $this->committeeType?->localizedName() ?: ui('Central');
    }

    public function levelBadgeClass(): string
    {
        return $this->committeeLevel?->badge_color ?: 'level-district';
    }

    public function locationLabel(): string
    {
        if ($this->metropolitan) {
            return $this->metropolitan->displayName();
        }

        if ($this->upazila) {
            return $this->upazila->displayName();
        }

        if ($this->district) {
            return $this->district->displayName();
        }

        if ($this->division) {
            return $this->division->displayName();
        }

        return ui('Central');
    }

    public function effectiveStatus(): string
    {
        if ($this->committee_status === 'former') {
            return 'former';
        }

        if ($this->committee_status === 'expired') {
            return 'expired';
        }

        if ($this->end_date && $this->end_date->lt(today())) {
            return 'expired';
        }

        return 'current';
    }

    public function statusLabel(): string
    {
        return ui(self::STATUSES[$this->effectiveStatus()] ?? 'Current');
    }

    public function statusBadgeClass(): string
    {
        return match ($this->effectiveStatus()) {
            'expired' => 'badge-expired',
            'former' => 'badge-former',
            default => 'badge-current',
        };
    }

    public function displayMemberCount(): int
    {
        if ($this->relationLoaded('committeeMembers')) {
            return $this->committeeMembers->count();
        }

        if (isset($this->attributes['committee_members_count'])) {
            return (int) $this->attributes['committee_members_count'];
        }

        return $this->committeeMembers()->count();
    }

    public function displayExecutiveMemberCount(): int
    {
        if ($this->relationLoaded('committeeMembers')) {
            return $this->committeeMembers->where('is_executive', true)->count();
        }

        if (isset($this->attributes['executive_members_count'])) {
            return (int) $this->attributes['executive_members_count'];
        }

        return $this->committeeMembers()->where('is_executive', true)->count();
    }

    public function remainingDays(): ?int
    {
        if (! $this->end_date) {
            return null;
        }

        return (int) today()->diffInDays($this->end_date, false);
    }

    public function termDurationLabel(): string
    {
        if (! $this->start_date || ! $this->end_date) {
            return '—';
        }

        $months = (int) round($this->start_date->diffInMonths($this->end_date));
        if ($months >= 12) {
            $years = (int) round($months / 12);

            return system_number($years).' '.(app()->getLocale() === 'bn' ? 'বছর' : ($years === 1 ? 'Year' : 'Years'));
        }

        return system_number(max($months, 1)).' '.(app()->getLocale() === 'bn' ? 'মাস' : 'Months');
    }

    /** @return array{address: ?string, phone: ?string, email: ?string, website: ?string} */
    public function resolvedContact(): array
    {
        return [
            'address' => $this->office_address ?: $this->organization?->address,
            'phone' => $this->contact_phone ?: $this->organization?->phone,
            'email' => $this->contact_email ?: $this->organization?->email,
            'website' => $this->contact_website ?: $this->organization?->website,
        ];
    }
}
