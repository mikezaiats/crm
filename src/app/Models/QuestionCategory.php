<?php

namespace App\Models;

use App\Models\Scopes\QuestionCategoryScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuestionCategory extends TranslationModel
{
    use HasFactory;
    use QuestionCategoryScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        '0' => 'inactive',
        '1' => 'active',
    ];

    public static $category_logos = [
        'source_of_fund' => 'templates/crm/default/imgs/financial_information.png',

    ];

    public $translatable = ['name'];

    protected $guarded = ['id'];

    public static function getQuestionCategories()
    {
        return self::getTranslatedContent(self::all(), session('locale'));
    }
}
