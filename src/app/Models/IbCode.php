<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IbCode extends Model
{
    use HasFactory ;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public const MAX_IB_ACCOUNTS = 999;

    public const MAX_CLIENTS_UNDER_IB = 999;

    protected $guarded = ['id'];

    public static function generateIbCode($application_id, $platforms)
    {
        $platforms = TradingPlatform::query()->whereIn('id', $platforms)->get() ;

        $application = Application::findOrFail($application_id);
        foreach ($platforms as $platform) {
            $ib_code = self::where('application_id', $application_id)
                ->where('status', 1)
                ->where('trading_platform_id', $platform->id)
                ->first()?->code;

            if (!$ib_code) {
                $ib_code = MtAccount::generateNewIbCode([
                    'platform' => $platform->name,
                    'user' => $application->mainUser,
                ]);

                self::create([
                    'application_id' => $application_id,
                    'code' => $ib_code,
                    'trading_platform_id' => $platform->id,
                    'status' => 1,
                ]);
            }
        }
    }

    public function platform()
    {
        return $this->belongsTo(TradingPlatform::class, 'trading_platform_id');
    }
}
