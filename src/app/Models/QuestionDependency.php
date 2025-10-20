<?php

namespace App\Models;

use App\Models\Scopes\QuestionDependencyScopes;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuestionDependency extends Model
{
    use HasFactory;
    use QuestionDependencyScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function question()
    {
        return $this->belongsTo(AsicQuestion::class, 'question_id');
    }

    public function answer()
    {
        return $this->belongsTo(AsicAnswer::class, 'answer_id');
    }

    public function dependentQuestion()
    {
        return $this->belongsTo(AsicQuestion::class, 'dependent_question_id');
    }

    public function dependentAnswer()
    {
        return $this->belongsTo(AsicAnswer::class, 'dependent_answer_id');
    }

    public function dependentQuestionSecond()
    {
        return $this->belongsTo(AsicQuestion::class, 'dependent_question_id_second');
    }

    public function dependentAnswerSecond()
    {
        return $this->belongsTo(AsicAnswer::class, 'dependent_answer_id_second');
    }
}
