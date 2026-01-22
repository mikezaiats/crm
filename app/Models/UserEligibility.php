<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserEligibility extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public const ELEIGIBILITY_QUES_COUNT = 5;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function asicQuestion()
    {
        return $this->belongsTo(AsicQuestion::class);
    }

    public function getTranslatedAsicQuestion($locale)
    {
        return AsicQuestion::getTranslatedContent($this->asicQuestion()->get(), $locale);
    }

    public function asicAnswer()
    {
        return $this->belongsTo(AsicAnswer::class);
    }
}
