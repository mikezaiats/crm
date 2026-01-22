<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AdjustEvent extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_unique' => 'boolean',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'user_adjust_events',
            'adjust_event_id',
            'user_id'
        )->using(UserAdjustEvent::class);
    }
}
