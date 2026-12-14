<?php

namespace App\Models;

class MembershipFee extends MembershipContent
{
    protected $table = 'membership_fees';

    protected $casts = [
        'is_active' => 'boolean',
        'is_note' => 'boolean',
    ];
}
