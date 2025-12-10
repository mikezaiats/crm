<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PageView extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public function viewable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function createView($class, $user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        if (!$class->relationLoaded('viewers')) {
            $class->loadMissing('viewers');
        }

        if ($class->viewers->isEmpty()
            || $class->viewers->last()->user_id != $user->id
            || $class->viewers->last()->created_at->diffInMinutes(now()) > 2) {
            // record once each 2 mins
            PageView::query()->create([
                'viewable_id' => $class->id,
                'viewable_type' => get_class($class),
                'user_id' => $user->id,
            ]);
        }
    }
}
