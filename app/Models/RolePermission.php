<?php

namespace App\Models;

use App\Models\Scopes\RolePermissionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;

/**
 * @method static RolePermission roleId($roleId)
 */
class RolePermission extends BaseModel
{
    use TimezoneAware;
    use RolePermissionScopes;
    use ActivityLog;

    public $timestamps = false;

    protected $table = 'role_permission';

    protected $guarded;

    /* ---- Scopes --- */
}
