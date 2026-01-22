<?php

namespace App\Models\Scopes;

trait MailTemplateScopes
{
    public function scopeBasedId($query, $id)
    {
        return $query->where('id', $id);
    }

    public function scopeBasedUserId($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeSearchBy($query, $column, $value)
    {
        return $query->where($column, 'LIKE', "%{$value}%");
    }
}
