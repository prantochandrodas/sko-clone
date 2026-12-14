<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipApplication extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'under-review', 'approved', 'correction', 'rejected'];

    public static function initialStatus(): string
    {
        return system_setting('auto_approve_membership', false) ? 'approved' : 'pending';
    }

    protected $table = 'member_organization';

    protected $guarded = ['*'];

    protected function casts(): array
    {
        return ['starts_at' => 'date', 'expires_at' => 'date', 'reviewed_at' => 'datetime', 'review_history' => 'array'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function code(): string
    {
        return 'APP-'.$this->member_id.'-'.$this->organization_id;
    }
}
