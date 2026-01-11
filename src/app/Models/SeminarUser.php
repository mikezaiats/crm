<?php

namespace App\Models;

use App\Models\Scopes\SeminarUserScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SeminarUser extends Model
{
    use HasFactory;
    use SeminarUserScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $perPage = 50;

    protected $guarded = ['id'];

    protected $casts = ['deleted_at' => 'datetime'];

    public function seminar()
    {
        return $this->belongsTo(Seminar::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    // Scopes
    public function inCharge()
    {
        return $this->belongsTo(Application::class, 'account_manager');
    }

    public function affiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }

    public static $statues = [
        0 => 'New',
        1 => 'Phone call/Email sent',
        2 => 'Not interested',
        3 => 'Deal closed',
    ];
}
