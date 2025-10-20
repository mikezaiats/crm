<?php

namespace App\Models;

use App\Traits\Cacheable;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketTag extends TranslationModel
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    protected $guarded = ['id'];

    public $translatable = ['name'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($tag) {
            $tag->userTicketTags()->delete();
        });
    }

    public function userTicketTags()
    {
        return $this->hasMany(UserTicketTag::class);
    }
}
