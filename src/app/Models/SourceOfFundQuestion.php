<?php

namespace App\Models;

use App\Models\Scopes\SourceOfFundQuestionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class SourceOfFundQuestion extends TranslationModel
{
    use SoftDeletes;
    use SourceOfFundQuestionScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $types = [
        'text',
        'radio',
        'checkbox',
        'dropdown',
        'file',
        'number',
    ];

    protected $guarded = ['id'];

    protected $translatable = [
        'name',
    ];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($question) {
            $question->answers()->delete();
            $question->userSourceOfFundAnswer()->delete();
        });
    }

    public static function getSourceOfFunds()
    {
        return self::getTranslatedContent(self::all(), session('locale'));
    }

    public function userSourceOfFundAnswer()
    {
        return $this->hasMany(UserSourceOfFundAnswer::class);
    }

    public function answers()
    {
        return $this->hasMany(SourceOfFundAnswer::class);
    }

    public function affiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }

    public function getTranslatedAnswers($locale)
    {
        return SourceOfFundAnswer::getTranslatedContent($this->answers()->get(), $locale);
    }
}
