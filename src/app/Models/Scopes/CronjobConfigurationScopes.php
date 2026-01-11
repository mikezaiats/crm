<?php

namespace App\Models\Scopes;

trait CronjobConfigurationScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeCommand($query, $command)
    {
        return $query->where('command', 'like', '%' . $command . '%');
    }
}
