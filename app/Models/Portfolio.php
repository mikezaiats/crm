<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Scopes\PortfolioScopes;

class Portfolio extends Model
{
    use HasFactory;
    use ActivityLog;
    use TimezoneAware;
    use SoftDeletes;
    use PortfolioScopes;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'contact_info' => 'array',
    ];

    public static $contactTypes = [
        'email',
        'phone' ,
        'whatsapp',
        'linkedin',
        'affiliate_link'
    ];
}
