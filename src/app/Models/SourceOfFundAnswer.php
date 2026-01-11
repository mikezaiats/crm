<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class SourceOfFundAnswer extends TranslationModel
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = [
        'name',
    ];

    protected $casts = [
        'is_text' => 'boolean',
    ];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($answer) {
            $answer->userSourceOfFundAnswer()->delete();
        });
    }

    public function sourceOfFundQuestion()
    {
        return $this->belongsTo(SourceOfFundQuestion::class);
    }

    public function userSourceOfFundAnswer()
    {
        return $this->hasMany(UserSourceOfFundAnswer::class);
    }
}
