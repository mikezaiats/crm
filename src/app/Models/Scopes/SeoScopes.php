<?php

namespace App\Models\Scopes;

trait SeoScopes
{
    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', '%'.$title.'%');
    }

    public function scopeKey($query, $key)
    {
        return $query->where('key', 'like', '%'.$key.'%');
    }
}
