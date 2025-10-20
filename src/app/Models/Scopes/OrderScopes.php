<?php

namespace App\Models\Scopes;

trait OrderScopes
{
    public function scopeOrder($query, $order)
    {
        return $query->where('order_type_id', $order);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeEmailTagId($query, $tagId)
    {
        return $query->whereHas('emailTag', function ($t) use ($tagId) {
            $t->where('id', $tagId);
        });
    }

    public function scopeDepartment($query, $department)
    {
        return $query->where('role_id', $department);
    }

    public function scopeEntity($query, $entity)
    {
        return $query->whereHas('application.affiliateWebsite.regulationEntity', function ($a) use ($entity) {
            $a->where('id', $entity);
        });
    }

    public function scopeCreatedAtFrom($query, $created_from)
    {
        return $query->whereDate('created_at', '>=', $created_from);
    }

    public function scopeCreatedAtTo($query, $created_to)
    {
        return $query->whereDate('created_at', '<=', $created_to);
    }
}
