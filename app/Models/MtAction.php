<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MtAction extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function email_tag(): BelongsTo
    {
        return $this->belongsTo(EmailTag::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }
}
