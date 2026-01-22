<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppParentRelation extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function parentApplication()
    {
        return $this->belongsTo(Application::class, 'parent_app_id');
    }

    // other functions

    public static function removeChildFromParents(int $child_app_id)
    {
        // Get the parent accounts and child accounts for the given child_app_id.
        $parentAccounts = self::getParentAccounts($child_app_id);

        if (!empty($parentAccounts)) {
            $allChildIds = self::getChildAccounts($child_app_id);

            foreach ($parentAccounts as $parentAppId) {
                // to avoide removing the parent from itself
                if ($parentAppId == $child_app_id) {
                    continue;
                }

                // Find the parent model with the given parent_app_id.
                $parent = self::query()->where('parent_app_id', $parentAppId)->first();

                // If the parent exists, update its child_app_ids.
                if ($parent) {
                    $allParentIds = json_decode($parent->child_app_ids, true);

                    // Find the index of the child_app_id in the parent's child_app_ids.
                    $key = array_search($child_app_id, $allParentIds);

                    if ($key !== false) {
                        // Remove the child_app_id from the parent's child_app_ids.
                        unset($allParentIds[$key]);

                        // Remove the child's child_app_ids from the parent's child_app_ids.
                        if (!empty($allChildIds)) {
                            $allParentIds = array_diff($allParentIds, $allChildIds);
                        }

                        // Convert the array to JSON and update the parent's child_app_ids.
                        $parent->child_app_ids = json_encode(array_values(array_unique($allParentIds)), JSON_NUMERIC_CHECK);
                        $parent->save();
                    }
                }
            }
        }
    }

    public static function addChildToParents(int $first_parent, int $new_app_id)
    {
        // 1- update the first parent, to add the new application_id
        // 2- update all parents, to add the new application_id for each one of them
        $all_child_ids = self::getChildAccounts($new_app_id);

        self::addChild($first_parent, $new_app_id, $all_child_ids);

        $all_parents = self::getParentAccounts($first_parent);

        foreach ($all_parents as $parent_app_id) {
            self::addChild($parent_app_id, $new_app_id, $all_child_ids);
        }
    }

    public static function getParentAccounts(int $child_id)
    {
        return self::query()->whereJsonContains('child_app_ids', (int) $child_id)->pluck('parent_app_id')->toArray() ?? [];
    }

    public static function getChildAccounts(int $parent_id)
    {
        $all_parent_ids = self::query()->where('parent_app_id', $parent_id)->pluck('child_app_ids')->first() ?? null;

        return json_decode($all_parent_ids);
    }

    public static function fetchChildAppIds(array $ids)
    {
        return self::query()->whereIn('parent_app_id', $ids)->get(['child_app_ids'])
            ->flatMap(function ($childs) {
                return json_decode((string) $childs->child_app_ids);
            })->toArray();
    }

    private static function addChild(int $parentAppId, int $newAppId, $allChildIds)
    {
        // Fetch the first record with the given parent_app_id or create a new one if not found.
        $parentFirstLevel = self::firstOrNew(['parent_app_id' => $parentAppId]);

        // Check if the record was found or created successfully.
        if ($parentFirstLevel) {
            // Convert the child_app_ids from JSON to a PHP array.
            $allParentIds = json_decode($parentFirstLevel->child_app_ids, true);

            // Add the new_app_id to the array.
            $allParentIds[] = $newAppId;

            // Merge the additional child_app_ids, if any.
            if ($allChildIds != null && count($allChildIds) > 0) {
                $allParentIds = array_merge($allParentIds, $allChildIds);
            }

            // Remove duplicates and re-index the array, then convert it back to JSON.
            $parentFirstLevel->child_app_ids = json_encode(array_values(array_unique($allParentIds)), JSON_NUMERIC_CHECK);

            // Save the updated record.
            $parentFirstLevel->save();
        }
    }

    public static function getDepartmentManagerEmails($app_id)
    {
        $manager = self::query()
            ->whereJsonContains('child_app_ids', $app_id)
            ->whereHas('parentApplication', function ($app) {
                $app->active()->whereHas('mainUser.role', function ($r) {
                    $r->where('is_manager', 1);
                });
            })
            ->with('parentApplication.mainUser')
            ->first();

        return $manager?->parentApplication?->mainUser?->email;
    }
}
