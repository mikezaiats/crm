<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebinarEntity extends Model
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function webinar()
    {
        return $this->belongsTo(Webinar::class);
    }

    public function regulationEntity()
    {
        return $this->belongsTo(RegulationEntity::class);
    }
}
