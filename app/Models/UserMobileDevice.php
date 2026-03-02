<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMobileDevice extends BaseModel
{
    use Cacheable;

    protected $guarded = ['id'];

    protected $casts = [
        'utm_data' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
