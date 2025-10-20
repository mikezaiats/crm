<?php

namespace App\Models\Scopes;

trait LanguageScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }

    public function scopeAbbreviation($query, $abbreviation)
    {
        return $query->where('abbreviation', 'like', '%'.$abbreviation.'%');
    }
}
