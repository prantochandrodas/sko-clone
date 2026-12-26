<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommitteeMemberApplication extends Model
{
    public function approvals(): HasMany
    {
        return $this->hasMany(CommitteeApplicationApproval::class, 'application_id')->oldest()->orderBy('id');
    }

    public const array PAYMENT_STATUSES = [
        'unpaid' => ['bn' => 'অপরিশোধিত', 'en' => 'Unpaid', 'badge' => 'approval-pending'],
        'paid' => ['bn' => 'পরিশোধিত', 'en' => 'Paid', 'badge' => 'approval-approved'],
    ];

    public const array APPROVAL_STATUSES = [
        'pending' => ['bn' => 'অপেক্ষমাণ', 'en' => 'Pending', 'badge' => 'approval-pending'],
        'approved' => ['bn' => 'অনুমোদিত', 'en' => 'Approved', 'badge' => 'approval-approved'],
        'rejected' => ['bn' => 'প্রত্যাখ্যাত', 'en' => 'Rejected', 'badge' => 'approval-rejected'],
    ];

    protected $fillable = [
        'application_no',
        'committee_id',
        'committee_level_id',
        'unit_charge',
        'member_count',
        'total_charge',
        'payment_status',
        'approval_status',
        'note',
        'applied_by',
        'approved_by',
        'approved_at',
        'approval_note',
    ];

    protected function casts(): array
    {
        return [
            'unit_charge' => 'decimal:2',
            'member_count' => 'integer',
            'total_charge' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    public function committee(): BelongsTo
    {
        return $this->belongsTo(Committee::class);
    }

    public function committeeLevel(): BelongsTo
    {
        return $this->belongsTo(CommitteeLevel::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CommitteeMemberApplicationItem::class, 'application_id')->orderBy('id');
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'applied_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function paymentLabel(): string
    {
        $status = $this->payment_status ?: 'unpaid';
        $lang = app()->getLocale() === 'en' ? 'en' : 'bn';

        return self::PAYMENT_STATUSES[$status][$lang] ?? self::PAYMENT_STATUSES['unpaid'][$lang];
    }

    public function paymentBadgeClass(): string
    {
        $status = $this->payment_status ?: 'unpaid';

        return self::PAYMENT_STATUSES[$status]['badge'] ?? 'approval-pending';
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
}
