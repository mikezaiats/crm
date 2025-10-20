<?php

namespace App\Models;

use App\Models\Scopes\MtGroupSharedScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MtGroupShared extends Model
{
    use SoftDeletes;
    use MtGroupSharedScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $table = 'mt_groups_shared';

    protected $perPage = 50;

    protected $guarded = ['id'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($shared) {
            // Determine the owner application ID either directly or via relationships.
            $ownerAppId = $shared->application_id ?: optional($shared->mtGroup->mtAccount)->application_id;

            // Proceed only if an owner application ID is found.
            if (!empty($ownerAppId)) {
                // Delete all associated AppAvailableGroups based on conditions.
                // Leveraging query efficiency and readability improvements.
                AppAvailableGroup::query()->where('mt_group_id', $shared->mt_group_id)
                     ->whereHas('application', function ($query) use ($ownerAppId) {
                         $query->whereHas('appRelation', function ($query) use ($ownerAppId) {
                             $query->where('parent_app_id', $ownerAppId);
                         });
                     })->delete();
            }
        });
    }

    public function mtAccount(): BelongsTo
    {
        return $this->belongsTo(MtAccount::class);
    }

    public function mtGroup(): BelongsTo
    {
        return $this->belongsTo(MtGroup::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function mtAccounts()
    {
        return $this->hasMany(MtAccount::class, 'mt_group_id', 'mt_group_id');
    }

    public function appAvailableGroups()
    {
        return $this->hasMany(AppAvailableGroup::class, 'mt_group_id', 'mt_group_id');
    }
}
