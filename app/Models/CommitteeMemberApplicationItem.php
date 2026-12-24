<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommitteeMemberApplicationItem extends Model
{
    protected $fillable = [
        'application_id',
        'member_id',
        'committee_designation_id',
        'is_executive',
        'is_top_leader',
    ];

    protected function casts(): array
    {
        return [
            'is_executive' => 'boolean',
            'is_top_leader' => 'boolean',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(CommitteeMemberApplication::class, 'application_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class)->withoutGlobalScope('user-access');
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(CommitteeDesignation::class, 'committee_designation_id');
    }
}
