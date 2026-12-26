<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommitteeApplicationApproval extends Model
{
    protected $fillable = ['application_id', 'committee_level_id', 'user_id', 'decision', 'is_final', 'note'];

    protected function casts(): array
    {
        return ['is_final' => 'boolean'];
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(CommitteeLevel::class, 'committee_level_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
