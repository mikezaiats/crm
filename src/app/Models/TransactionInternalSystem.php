<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionInternalSystem extends Model
{
    use HasFactory ;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public static function postedRoles()
    {
        $roles = Role::$sr_accounting_roles;
        $roles[] = 'admin';

        return $roles;
    }

    public static function canRecordedBy($user)
    {
        return in_array($user?->role?->name, Role::$accounting_roles) || $user?->role?->name == 'admin';
    }

    public static function canPostedBy($user)
    {
        return in_array($user?->role?->name, self::postedRoles());
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }
}
