<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassificationOption extends TranslationModel
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        '1' => 'Active',
        '0' => 'In Active',
    ];

    protected $perPage = 50;

    protected $guarded = ['id'];

    protected $translatable = ['display_name'];

    public static function getActiveClassificationOptions()
    {
        return self::getTranslatedContent(self::query()->where('status', '1')->with(['translations'])->get(), session('locale'))->pluck('display_name', 'id');
    }

    public function applicationClassificationOption()
    {
        return $this->hasMany(AppClassification::class);
    }
}
