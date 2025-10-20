<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class PoliticallyPersonAnswer extends TranslationModel
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $table = 'kyc_questionnaire_answers';

    protected $translatable = [
        'name',
    ];

    protected $perPage = 50;

    public function politicallyPersonQuestion()
    {
        return $this->belongsTo(PoliticallyPersonQuestion::class, 'kyc_questionnaire_id');
    }
}
