<?php

namespace App\Models;

use App\Models\Scopes\EmailTagScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmailTag extends TranslationModel
{
    use HasFactory;
    use EmailTagScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $types = [
        'transaction',
        'order',
        'ticket',
        'trade',
    ];

    protected $guarded = ['id'];

    protected $translatable = ['text'];

    protected $casts = [
        'websites_ids' => 'array',
        'department_ids' => 'array',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function emailTagSubType()
    {
        return $this->hasOne(EmailTagSubType::class);
    }

    public function affiliateWebsites()
    {
        $this->belongsTo(AffiliateWebsite::class);
    }
}
