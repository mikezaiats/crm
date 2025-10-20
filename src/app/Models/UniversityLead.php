<?php

namespace App\Models;

use App\Models\Scopes\UniversityLeadScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UniversityLead extends Model
{
    use SoftDeletes;
    use UniversityLeadScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static $id_types = [
        1 => 'Jordanian National ID',
        2 => 'Residency Permit',
        3 => 'Passport',
    ];

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function college()
    {
        return $this->belongsTo(UniversityCollege::class);
    }
}
