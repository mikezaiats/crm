<?php

namespace App\Models;

use App\Models\Scopes\AppWalletScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppWallet extends Model
{
    use SoftDeletes;
    use AppWalletScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($currency) {
            $currency->appWalletDailies()->delete();
        });
    }

    public static function isSiteWalletable($siteName = null)
    {
        $isSiteWalletable = site_config('ingot_wallet', $siteName);
        if ($isSiteWalletable && $isSiteWalletable == 'yes') {
            return true;
        }
    }

    public function appWalletDailies()
    {
        return $this->hasMany(DailyAppWallet::class);
    }

    public function walletDailiesAt()
    {
        return $this->hasOne(DailyAppWallet::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function transactionLogs()
    {
        return $this->hasMany(TransactionLog::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function getAppWalletId()
    {
        return 'INGOT-EW-' . $this->application_id;
    }
}
