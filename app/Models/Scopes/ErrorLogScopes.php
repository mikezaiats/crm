<?php

namespace App\Models\Scopes;

trait ErrorLogScopes
{
    public function scopeTableName($query, $name)
    {
        return $query->where('table_name', 'like', '%'.$name.'%');
    }

    public function scopeError($query, $error)
    {
        return $query->where('error', 'like', '%'.$error.'%');
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', 'like', '%'.$status.'%');
    }
}
