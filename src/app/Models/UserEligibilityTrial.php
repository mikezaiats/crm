<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserEligibilityTrial extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public const KYC = 1;

    public const WHOLESALE = 2;

    public const ELIGIBILITY_ASSESSMENT_TEST = 3;

    public const FIRST_ATTEMPT = 1;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
