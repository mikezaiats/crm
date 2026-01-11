<?php

namespace App\Models;

use App\Models\Scopes\FlagTypeScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FlagType extends Model
{
    use SoftDeletes;
    use FlagTypeScopes;
    use TimezoneAware;
    use ActivityLog;

    public const COLORS = [
        '0' => 'yellow',
        '1' => 'green',
        '2' => 'red',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($tag) {
            $tag->flagTypeLogs()->delete();
        });
    }

    public function commenter()
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }

    public function commentable()
    {
        return $this->morphTo('commentable', 'model_type', 'model_id');
    }

    public function getCommentableUser()
    {
        if ($this->commentable instanceof User) {
            return $this->commentable;
        } elseif ($this->commentable instanceof Application) {
            $this->commentable->loadMissing('mainUser');

            return $this->commentable->mainUser;
        } elseif ($this->commentable instanceof Transaction || $this->commentable instanceof Order) {
            $this->commentable->loadMissing('user');

            return $this->commentable->user;
        }

        return false;
    }

    public function application()
    {
        return $this->morphMany(Application::class, 'model');
    }

    public function transaction()
    {
        return $this->morphMany(Transaction::class, 'model');
    }

    public function flagTypeLogs()
    {
        return $this->hasMany(FlagTypeLog::class)->latest('id');
    }

    public function getBadgeClass()
    {
        return match ($this->color) {
            0 => 'bg-warning-light',
            1 => 'bg-success-light',
            2 => 'bg-danger-light',
            default => 'bg-secondary'
        };
    }
}
