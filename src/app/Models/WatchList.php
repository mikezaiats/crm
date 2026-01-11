<?php

namespace App\Models;

use App\Models\Scopes\WatchListScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WatchList extends Model
{
    use SoftDeletes;
    use WatchListScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($watchList) {
            $watchList->WatchListApplications()->delete();
            $watchList->WatchListMtAccounts()->delete();
        });
    }

    public static function isMyWatchList($id)
    {
        $user = auth()->user();

        return self::query()->where(['id' => $id, 'user_id' => $user->id])->exists();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function WatchListApplications()
    {
        return $this->hasMany(WatchListApplication::class);
    }

    public function WatchListMtAccounts()
    {
        return $this->hasMany(WatchListMtAccount::class);
    }
}
