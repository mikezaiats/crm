<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserPoliticallyPersonAnswer extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $table = 'user_kyc_questionnaire_answers';

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function politicallyPersonQuestion()
    {
        return $this->belongsTo(PoliticallyPersonQuestion::class, 'kyc_questionnaire_id');
    }

    public function getTranslatedPoliticallyPersonQuestion()
    {
        return PoliticallyPersonQuestion::getTranslatedContent($this->politicallyPersonQuestion()->get(), session('locale'));
    }

    public function getTranslatedPoliticallyPersonAnswerr()
    {
        return PoliticallyPersonAnswer::getTranslatedContent($this->politicallyPersonAnswer()->get(), session('locale'));
    }

    public function politicallyPersonAnswer()
    {
        return $this->belongsTo(PoliticallyPersonAnswer::class, 'kyc_questionnaire_answer_id');
    }
}
