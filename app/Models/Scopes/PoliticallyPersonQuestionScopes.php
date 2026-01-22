<?php

namespace App\Models\Scopes;

trait PoliticallyPersonQuestionScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }
}
