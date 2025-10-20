<?php

namespace App\Models\Scopes;

trait AppRelationLogScopes
{
    public function scopeComment($query, $comment)
    {
        return $query->where('comment', 'like', "%$comment%");
    }
}
