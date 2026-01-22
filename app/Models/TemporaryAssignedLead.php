<?php

namespace App\Models;

use App\Models\Scopes\TemporaryAssignedLeadScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TemporaryAssignedLead extends Model
{
    use HasFactory;
    use TemporaryAssignedLeadScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public static function getTempAssign($delegated_app_id)
    {
        $from_id = self::where('to_id', '=', $delegated_app_id)
            ->activeVacation()
            ->value('from_id');

        return $from_id;
    }

    public function delegatedApp(): BelongsTo
    {
        return $this->belongsTo(Application::class, 'to_id');
    }

    public function vacationApp(): BelongsTo
    {
        return $this->belongsTo(Application::class, 'from_id');
    }
}
