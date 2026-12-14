<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Committee extends Model
{
    public const array STATUSES = [
        'current' => 'Current',
        'former' => 'Former',
        'expired' => 'Expired',
    ];

    protected $fillable = [
        'organization_id',
        'committee_type_id',
        'division_id',
        'district_id',
        'name_bn',
        'name_en',
        'slug',
        'tenure_bn',
        'tenure_en',
        'start_date',
        'end_date',
        'committee_status',
        'reference_no',
        'description_bn',
        'description_en',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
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

    public function division(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'division_id')->withoutGlobalScope('user-access');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(GeographicArea::class, 'district_id')->withoutGlobalScope('user-access');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function localized(string $field): ?string
    {
        $isEn = app()->getLocale() === 'en';
        $primary = $isEn ? "{$field}_en" : "{$field}_bn";
        $fallback = $isEn ? "{$field}_bn" : "{$field}_en";

        return $this->{$primary} ?: $this->{$fallback};
    }

    public function localizedTenure(): string
    {
        $explicit = $this->localized('tenure');
        if ($explicit !== null && $explicit !== '') {
            return $explicit;
        }

        if ($this->start_date && $this->end_date) {
            $start = system_number((int) $this->start_date->format('Y'));
            $end = system_number((int) $this->end_date->format('Y'));

            return $start.' - '.$end;
        }

        if ($this->start_date) {
            return system_number((int) $this->start_date->format('Y'));
        }

        if ($this->end_date) {
            return system_number((int) $this->end_date->format('Y'));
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

    public function locationLabel(): string
    {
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
        if (array_key_exists((string) $this->committee_status, self::STATUSES)) {
            return (string) $this->committee_status;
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
}
