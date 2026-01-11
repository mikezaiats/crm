<?php

namespace App\Models\Scopes;

trait TutorialVideoScopes
{
    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', '%'.$title.'%');
    }
}
