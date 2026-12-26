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

    /** A membership counts as "renewal due" when it expires within this many days. */
    public const RENEWAL_DAYS = 30;

    /** How long one renewal lasts. */
    public const RENEWAL_YEARS = 1;

    /**
     * Status shown on the Membership Status & Expiry page. It is worked out, not stored:
     *   canceled / suspended -> the member was canceled or suspended
     *   expired              -> approved, and the expiry date has passed
     *   renewal              -> approved, and it expires within RENEWAL_DAYS days
     *   active               -> approved and valid
     *   null                 -> not approved yet, so there is no membership status
     * The member relation must be loaded.
     */
    public function membershipStatus(): ?string
    {
        $memberStatus = $this->member?->status;
        if ($memberStatus === 'cancelled') {
            return 'canceled';
        }
        if ($memberStatus === 'suspended') {
            return 'suspended';
        }
        if ($this->application_status !== 'approved') {
            return null;
        }
        if (! $this->expires_at) {
            return 'active';
        }

        $today = now()->startOfDay();
        if ($this->expires_at->lt($today)) {
            return 'expired';
        }

        return $this->expires_at->lte($today->copy()->addDays(self::RENEWAL_DAYS)) ? 'renewal' : 'active';
    }

    /** Days until the expiry date (negative when it has passed), or null when there is no expiry date. */
    public function daysLeft(): ?int
    {
        return $this->expires_at ? (int) now()->startOfDay()->diffInDays($this->expires_at, false) : null;
    }

    public function code(): string
    {
        return 'APP-'.$this->member_id.'-'.$this->organization_id;
    }
}
