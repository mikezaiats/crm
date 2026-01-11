<?php

namespace App\Models;

use App\Models\Scopes\PoliticallyPersonQuestionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class PoliticallyPersonQuestion extends TranslationModel
{
    use SoftDeletes;
    use PoliticallyPersonQuestionScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $types = [
        'radio',
        'checkbox',
        'dropdown',
    ];

    protected $guarded = ['id'];

    protected $table = 'kyc_questionnaire';

    protected $perPage = 50;

    protected $translatable = ['name'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($question) {
            $question->answers()->delete();
        });
    }

    public static function getPoliticallyPerson()
    {
        return self::getTranslatedContent(self::all(), session('locale'));
    }

    public function answers()
    {
        return $this->hasMany(PoliticallyPersonAnswer::class, 'kyc_questionnaire_id');
    }

    public function affiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }

    public function userAnswers()
    {
        return $this->hasMany(PoliticallyPersonAnswer::class, 'kyc_questionnaire_id');
    }

    public function getTranslatedAnswers($locale)
    {
        return PoliticallyPersonAnswer::getTranslatedContent($this->answers()->get(), $locale);
    }
}
