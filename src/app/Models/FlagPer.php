<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FlagPer extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function entity()
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }

    public function commenter()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }
}
