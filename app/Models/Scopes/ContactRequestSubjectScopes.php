<?php

namespace App\Models\Scopes;

trait ContactRequestSubjectScopes
{
    public function scopeSubject($query, $subject)
    {
        return $query->where('subject', 'like', '%'.$subject.'%');
    }
}
