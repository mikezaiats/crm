<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmailTagSubType extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public function emailTag()
    {
        return $this->belongsTo(EmailTag::class);
    }

    public function emailTagSubTypeMorph()
    {
        return $this->morphTo('emailTagSubTypeMorph', 'model_type', 'model_id');
    }
}
