<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One line of the "Document history / Activity log" panel. */
class MemberDocumentLog extends Model
{
    protected $fillable = ['member_id', 'member_document_id', 'action', 'details', 'user_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(int $memberId, ?int $documentId, string $action, string $details): void
    {
        self::create([
            'member_id' => $memberId,
            'member_document_id' => $documentId,
            'action' => $action,
            'details' => $details,
            'user_id' => auth()->id(),
        ]);
    }
}
