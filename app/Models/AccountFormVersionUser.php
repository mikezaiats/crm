<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AccountFormVersionUser extends Pivot
{
    public $timestamps = false;

    protected $casts = [
        'notified' => 'boolean',
        'accepted_at' => 'datetime',
    ];

    public function version(): BelongsTo
    {
        return $this->belongsTo(AccountFormVersion::class, 'account_form_version_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
