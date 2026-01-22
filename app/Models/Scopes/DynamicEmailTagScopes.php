<?php

namespace App\Models\Scopes;

trait DynamicEmailTagScopes
{
    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'LIKE', '%' . $title . '%');
    }

    public function scopeTag($query, $tag)
    {
        return $query->where('tag', 'LIKE', '%' . $tag . '%');
    }
}
