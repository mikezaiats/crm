<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InternalEvent extends Model
{
    use ActivityLog;
    use SoftDeletes;
    use TimezoneAware;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public const STOP_OUT_EVENT = 'stop_out_five_percent';

    public const SUBSCRIBE_GLOBAL_RAMADAN_CAMPAIGN_2026 = 'subscribe_global_ramadan_campaign_2026';

    public const CLOSE_EXPO_DUBAI_CAMPAIGN = 'close_expo_dubai_campaign';

    public const OPEN_KENYA_SEMINAR = 'open_kenya_seminar';

    public const CHANGE_STOP_OUT_ELIGIBLE_GROUPS_AUTOMATIC = [
        'real\JO\ECN-USD_2t5' => 'real\JO\ECN-USD_2t5-5%',
        'real\JO\ECN-USD_SCALP' => 'real\JO\ECN-USD_SCALP-5%',
        'real\JO\ECN-USD' => 'real\JO\ECN-USD-5%',
        'real\JO\EVO-CashBack-10' => 'real\JO\EVO-CashBack-10-5%',
        'real\JO\EVO-CashBack-20' => 'real\JO\EVO-CashBack-20-5%',
        'real\JO\EVO-CashBack-30' => 'real\JO\EVO-CashBack-30-5%',
        'real\JO\Retail-USD' => 'real\JO\Retail-USD-5%',
        'real\JO\EVO-USD' => 'real\JO\EVO-USD-5%',
        'real\JO\EVO-USD_2t5' => 'real\JO\EVO-USD-5%_2t5',
        'real\JO\EVO-USD_SCALP' => 'real\JO\EVO-USD-5%_SCALP',
        'real\JO\Standard-USD_2t5' => 'real\JO\Standard-USD_2t5-5%',
        'real\JO\Standard-USD_SCALP' => 'real\JO\Standard-USD_SCALP-5%',
        'real\JO\Standard-USD' => 'real\JO\Standard-USD-5%',
    ];

    public const CHANGE_STOP_OUT_ELIGIBLE_GROUPS_MANUAL = [
        'real\JO\Cashback_20',
        'real\JO\Cashback_30',
        'real\JO\Retail-USD-552002000',
        'real\JO\Retail-USD-552002000_2t5',
        'real\JO\Retail-USD-552002000_SCALP',
        'real\JO\Standard-Cashback-Common-2',
        'real\JO\Standard-S3-Common-USD',
        'real\JO\Standard-USD-550003861',
        'real\JO\Standard-USD-552021000',
        'real\JO\Standard-USD-552021000_2t5',
        'real\JO\Standard-USD-552021000_SCALP',
        'real\JO\Standard-USD-552035000_2t5',
        'real\JO\Standard-USD-552035000',
        'real\JO\Standard-USD-552035000_SCALP',
        'real\JO\Standard-Common-USD',
        'real\JO\Standard-USD-652021000',
        'real\JO\Standard-USD-652021000_2t5',
        'real\JO\Standard-USD-652021000_SCALP',
        'real\JO\Standard-USD-552109000',
        'real\JO\Standard-USD-552109000_2t5',
        'real\JO\Standard-USD-552109000_SCALP',
        'real\JO\ECN-552109000',
        'real\JO\ECN-552109000_2t5',
        'real\JO\ECN-552109000_SCALP',
        'real\JO\Cashback_20_AH',
        'real\JO\Standard-USD-552030000',
        'real\JO\Standard-USD-552030000_2t5',
        'real\JO\Standard-USD-552030000_SCALP',
        'real\JO\EVO-USD-Mob',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
