<?php

namespace App\Models\Scopes;

trait MailNotifierScopes
{
    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', '%'.$title.'%');
    }
}
