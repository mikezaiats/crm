<?php

namespace App\Models\Scopes;

trait AsicAnswerScopes
{
    public function scopeAnswer($query, $question_answer)
    {
        return $query->where('question_answer', 'like', '%'.$question_answer.'%');
    }
}
