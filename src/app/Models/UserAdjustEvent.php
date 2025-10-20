<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class UserAdjustEvent extends Pivot
{
    public $timestamps = false;

    protected $table = 'user_adjust_events';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function adjustEvent(): BelongsTo
    {
        return $this->belongsTo(AdjustEvent::class);
    }
}
