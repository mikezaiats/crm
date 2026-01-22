<?php

namespace App\Models\Scopes;

trait EducationalArticleScopes
{
    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', '%'.$title.'%');
    }
}
