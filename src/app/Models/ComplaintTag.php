<?php

namespace App\Models;

use App\Traits\Cacheable;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ComplaintTag extends TranslationModel
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public $translatable = ['name'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($tag) {
            $tag->userComplaintTags()->delete();
        });
    }

    public function userComplaintTags()
    {
        return $this->hasMany(UserComplaintTag::class);
    }
}
