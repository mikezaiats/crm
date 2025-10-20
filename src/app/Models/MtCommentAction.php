<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class MtCommentAction extends Pivot
{
    use TimezoneAware;
    use ActivityLog;

    public function action(): BelongsTo
    {
        return $this->belongsTo(MtAction::class, 'action_id');
    }

    public function comment(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'comment_id');
    }
}
