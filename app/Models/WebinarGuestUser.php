<?php

namespace App\Models;

use App\Models\Scopes\WebinarGuestUserScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebinarGuestUser extends Model
{
    use HasFactory;
    use WebinarGuestUserScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function getUserHolderName()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getRegulatedEntity()
    {
        return $this->affiliateWebsite->regulationEntity->name ?? '-';
    }

    public function inCharge()
    {
        return $this->belongsTo(User::class, 'account_manager');
    }

    public function webinarUser()
    {
        return $this->hasone(WebinarUser::class, 'guest_id');
    }
}
