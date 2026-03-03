<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @mixin Builder
 */
class ConversAccount extends BaseModel
{
    use SoftDeletes;

    public $guarded = ['id'];

    protected $casts = [
        'preferences' => 'array',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function chats()
    {
        return $this->hasMany(ConversChat::class);
    }
}
