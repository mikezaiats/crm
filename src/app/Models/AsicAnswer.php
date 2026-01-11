<?php

namespace App\Models;

use App\Models\Scopes\AsicAnswerScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class AsicAnswer extends TranslationModel
{
    use SoftDeletes;
    use AsicAnswerScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['question_answer'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($answer) {
            $answer->userEligibilities()->delete();
            $answer->dependencies()->delete();
            $answer->secondaryDependencies()->delete();
        });
    }

    public function asicQuestion()
    {
        return $this->belongsTo(AsicQuestion::class);
    }

    public function userEligibilities()
    {
        return $this->hasMany(UserEligibility::class);
    }

    public function dependencies()
    {
        return $this->hasMany(QuestionDependency::class, 'dependent_answer_id');
    }

    public function secondaryDependencies()
    {
        return $this->hasMany(QuestionDependency::class, 'dependent_answer_id_second');
    }
}
