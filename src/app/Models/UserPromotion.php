<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserPromotion extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $table = 'user_promotion';

    protected $guarded = ['id'];

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function mtGroup()
    {
        return $this->belongsTo(MtGroup::class);
    }
}
