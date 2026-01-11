<?php

namespace App\Models\Scopes;

trait QuestionDependencyScopes
{
    public function scopeQuestion($query, $question)
    {
        return $query->where('question', 'like', '%'.$question.'%');
    }
}
