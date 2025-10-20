<?php

namespace App\Models\Scopes;

trait ManafActivityLogScopes
{
    public function scopeCreated($query)
    {
        return $query->where('action', self::ACTION_CREATED);
    }

    public function scopeUpdated($query)
    {
        return $query->where('action', self::ACTION_UPDATED);
    }

    public function scopeDeleted($query)
    {
        return $query->where('action', self::ACTION_DELETED);
    }

    public function scopeForModel($query, $model)
    {
        return $query->where('model_type', get_class($model))
            ->where('model_id', $model->id);
    }
}
