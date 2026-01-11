<?php

namespace App\Models\Scopes;

trait QuestionCategoryScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
