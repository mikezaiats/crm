<?php

namespace App\Models\Scopes;

trait AppAvailableGroupScopes
{
    public function scopeGroupName($query, $name)
    {
        return $query->whereHas('mtGroup', function ($q) use ($name) {
            $q->name($name);
        });
    }

    public function scopeGroupId($query, $id)
    {
        return $query->where('mt_group_id', $id);
    }

    public function scopeSharedGroupWithParentRelation($query)
    {
        return $query->join('app_relations', 'app_relations.child_app_id', '=', 'app_available_groups.application_id')
            ->whereColumn('app_available_groups.mt_group_id', 'mt_groups_shared.mt_group_id')
            ->whereColumn('mt_groups_shared.application_id', 'app_relations.parent_app_id')
            ->toBase();
    }
}
