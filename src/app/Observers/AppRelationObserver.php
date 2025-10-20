<?php

namespace App\Observers;

use App\Models\AppParentRelation;
use App\Models\AppRelation;
use App\Models\AppRelationLog;

class AppRelationObserver
{
    public function saved(AppRelation $appRelation)
    {
        if (!$appRelation->wasRecentlyCreated) {
            AppParentRelation::removeChildFromParents($appRelation->child_app_id);
        }

        // add relation to the parent
        if ($appRelation->parent_app_id) {
            AppParentRelation::addChildToParents($appRelation->parent_app_id, $appRelation->child_app_id);
        }

        // add relation to the closer
        if ($appRelation->closer_app_id &&
            $appRelation->closer_app_id != $appRelation->parent_app_id) {
            AppParentRelation::addChildToParents($appRelation->closer_app_id, $appRelation->child_app_id);
        }

        // add relation to the follower
        if ($appRelation->follower_app_id &&
            $appRelation->follower_app_id != $appRelation->closer_app_id &&
            $appRelation->follower_app_id != $appRelation->parent_app_id) {
            AppParentRelation::addChildToParents($appRelation->follower_app_id, $appRelation->child_app_id);
        }

        if ($appRelation->comment != 'refresh' && $appRelation->isDirty()) {
            AppRelationLog::query()->create([
                'app_relation_id' => $appRelation->id,
                'parent_app_id' => $appRelation->parent_app_id,
                'child_app_id' => $appRelation->child_app_id,
                'closer_app_id' => $appRelation->closer_app_id,
                'follower_app_id' => $appRelation->follower_app_id,
                'executed_by' => auth()->user()?->id ?? null,
                'follower_updated_at' => $appRelation->follower_updated_at,
                'closer_updated_at' => $appRelation->closer_updated_at,
                'comment' => $appRelation->comment,
                'ip_address' => ip_address(),
            ]);
        }
    }

    public function saving(AppRelation $appRelation)
    {
        if ($appRelation->isDirty('follower_app_id')) {
            $appRelation->follower_updated_at = now();
        }

        if ($appRelation->isDirty('closer_app_id')) {
            $appRelation->closer_updated_at = now();
        }
    }
}
