<?php

namespace App\Models;

use App\Models\Scopes\MicroPermissionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;

/**
 * @method static RolePermission
 */
class MicroPermission extends BaseModel
{
    use TimezoneAware;
    use MicroPermissionScopes;
    use ActivityLog;

    protected $table = 'micro_permissions';

    protected $guarded;

    /* ---- Scopes --- */
}
