<?php

namespace App\Models;

use App\Models\Scopes\WebinarUserScopes;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WebinarUser extends Model
{
    use HasFactory;
    use WebinarUserScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $casts = [
        'email_sent' => 'boolean',
    ];

    public static $statues = [
        1 => 'New',
        2 => 'Phone call/Email sent',
        3 => 'Not interested',
        4 => 'Deal closed',
    ];

    protected $perPage = 50;

    public function webinar()
    {
        return $this->belongsTo(Webinar::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function webinarGuestUsers()
    {
        return $this->belongsTo(WebinarGuestUser::class, 'guest_id');
    }

    public function getRegulatedEntity()
    {
        return $this->affiliateWebsite->regulationEntity->name ?? '-';
    }

    public function affiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class, 'affiliate_website_id');
    }

    public function webinarUser()
    {
        return $this->belongsTo(WebinarGuestUser::class, 'user_id');
    }
}
