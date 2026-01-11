<?php

namespace App\Models\Scopes;

trait SliderScopes
{
    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', '%'.$title.'%');
    }
}
