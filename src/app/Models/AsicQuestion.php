<?php

namespace App\Models;

use App\Models\Scopes\AsicQuestionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class AsicQuestion extends TranslationModel
{
    use SoftDeletes;
    use AsicQuestionScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $questionTypes = [
        self::KYC => 'Know Your Customer',
        self::WHOLESALE => 'Wholesale/Sophisticated',
        self::TARGET_MARKET_DETERMINATION_OLD => 'Target Market Determination Old',
        self::TARGET_MARKET_DETERMINATION => 'Target Market Determination',
        self::QUESTIONNAIRE_FOR_CLIENT_RISK => 'Client information',
        self::ELIGIBILITY_ASSESSMENT_TEST => 'Eligibility Assessment Test',
        self::ELIGIBILITY_ASSESSMENT_CALC_TEST => 'Eligibility Assessment Calculated Test',
        self::TARGET_MARKET_DETERMINATION_CORPORATE => 'Target Market Determination Corporate',
        self::QUESTIONNAIRE_FOR_CLIENT_RISK_CORPORATE => 'Client information Corporate',
        self::TRADING_EXPERIENCE => 'Trading Experience',
        self::INVESTMENT_KNOWLEDGE => 'Investment Knowledge',
        self::ABILITY_TO_BEAR_LOSSES => 'Ability to Bear Losses',
        self::ELIGIBILITY_ASSESSMENT_TEST_OLD => 'Eligibility Assessment Test Old',
        self::ELIGIBILITY_ASSESSMENT_CALC_TEST_OLD => 'Eligibility Assessment Calculated Test Old',
    ];

    public const KYC = 1;

    public const WHOLESALE = 2;

    public const TARGET_MARKET_DETERMINATION_OLD = 3; // The second questions for old clients

    public const QUESTIONNAIRE_FOR_CLIENT_RISK = 4; // The third questions for new clients

    public const ELIGIBILITY_ASSESSMENT_TEST_OLD = 5; // The first questions for old clients

    public const TARGET_MARKET_DETERMINATION_CORPORATE = 6; // The second questions for corporate clients ASIC

    public const QUESTIONNAIRE_FOR_CLIENT_RISK_CORPORATE = 7; // The third questions for corporate clients ASIC

    public const ELIGIBILITY_ASSESSMENT_CALC_TEST_OLD = 8; // The first questions for old clients

    public const TARGET_MARKET_DETERMINATION = 9; // The second questions for new clients

    public const TRADING_EXPERIENCE = 10; // The questions for CYPRUS clients

    public const INVESTMENT_KNOWLEDGE = 11; // The questions for CYPRUS clients

    public const ABILITY_TO_BEAR_LOSSES = 12; // The questions for CYPRUS clients

    public const ELIGIBILITY_ASSESSMENT_TEST = 13; // The first questions for new clients

    public const ELIGIBILITY_ASSESSMENT_CALC_TEST = 14; // The first questions calc for new clients

    protected $guarded = ['id'];

    protected $translatable = ['question'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($question) {
            $question->asicAnswer()->delete();
            $question->userEligibilities()->delete();
            $question->dependencies()->delete();
            $question->secondaryDependencies()->delete();
        });
    }

    public function asicAnswer()
    {
        return $this->hasMany(AsicAnswer::class);
    }

    public function getTranslatedAsicAnswer($locale)
    {
        return AsicAnswer::getTranslatedContent($this->asicAnswer()->get(), $locale);
    }

    public function userEligibilities()
    {
        return $this->hasMany(UserEligibility::class);
    }

    public function dependencies()
    {
        return $this->hasMany(QuestionDependency::class, 'dependent_question_id');
    }

    public function secondaryDependencies()
    {
        return $this->hasMany(QuestionDependency::class, 'dependent_question_id_second');
    }
}
