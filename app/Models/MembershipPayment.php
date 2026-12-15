<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipPayment extends Model
{
    public const STATUSES = ['pending', 'verified', 'rejected', 'correction'];

    public const METHODS = ['bKash', 'Nagad', 'Rocket', 'Bank receipt', 'Cash'];

    protected $fillable = ['member_id', 'organization_id', 'member_type', 'amount', 'payment_method', 'transaction_id', 'payment_status', 'date', 'created_by'];

    protected $attributes = ['payment_status' => 'pending', 'amount' => 0];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'date' => 'date', 'reviewed_at' => 'datetime'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class)->withoutGlobalScope('user-access');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Can the member still pay (or pay again)?
     * - verified payment      -> no, it is finished
     * - no transaction yet    -> yes
     * - rejected/correction   -> yes, the member has to pay again
     * - pending + transaction -> no, it is waiting for the admin to check it
     */
    public function needsPayment(): bool
    {
        if ($this->payment_status === 'verified') {
            return false;
        }

        return blank($this->transaction_id) || in_array($this->payment_status, ['rejected', 'correction'], true);
    }

    public function applicationCode(): string
    {
        return 'APP-' . $this->member_id . '-' . ($this->organization_id ?? 0);
    }
}
