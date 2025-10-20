<?php

namespace App\Models;

use App\Models\Scopes\UserRestrictionScopes;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserRestriction extends Model
{
    use HasFactory;
    use UserRestrictionScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public const ACTION_LOGIN = 1; // 01 in binary

    public const ACTION_RESET_PASSWORD = 2; // 10 in binary

    protected $casts = [
        'ip_addresses' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getActionBitmaskColumnAttribute(): array
    {
        return $this->getActionBitmaskColumn($this->actions_bitmask);
    }

    public function getActionBitmaskColumn(int $bitmask): array
    {
        $result = [];
        if ($bitmask & self::ACTION_LOGIN) {
            $result[] = 'Login';
        }

        if ($bitmask & self::ACTION_RESET_PASSWORD) {
            $result[] = 'Reset Password';
        }

        return $result;
    }
}
