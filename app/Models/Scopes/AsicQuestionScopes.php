<?php

namespace App\Models\Scopes;

trait AsicQuestionScopes
{
    public function scopeQuestion($query, $question)
    {
        return $query->where('question', 'like', '%'.$question.'%');
    }
}
