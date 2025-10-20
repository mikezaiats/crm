<?php

namespace App\Models;

use App\Models\Scopes\CurrencyScopes;

use App\Traits\Cacheable;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class Currency extends TranslationModel
{
    use SoftDeletes;
    use CurrencyScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    public static $cryptocurrencies = [
        'BTC',
        'BCH',
        'ETH',
        'LTC',
        'XRP',
    ];

    public static $transactional_currencies = [
        'interac' => 'CAD',
    ];

    public static $main_pair_currencies = [
        'EURUSD', 'AUDUSD', 'GBPUSD',
        'USDTRY', 'NZDUSD', 'USDCAD',
        'USDCHF', 'USDBHD',
    ];

    public const TYPES = [
        'fiat',
        'crypto',
    ];

    public $timestamps = true;

    protected $guarded = ['id'];

    protected $translatable = ['currency'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($currency) {
            $currency->mtGroups()->delete();
            $currency->appWallets()->delete();
            $currency->siteBankingDetails()->delete();
            $currency->reqTransactions()->delete();
            $currency->recTransactions()->delete();
            $currency->reqTransactionLogs()->delete();
            $currency->recTransactionsLogs()->delete();
            $currency->reqTemporaryFunds()->delete();
            $currency->recTemporaryFunds()->delete();
            $currency->appWalletDailies()->delete();
            $currency->appPaymentBanks()->delete();
        });
    }

    public static function getWalletableCurrenciesBasedWebsite()
    {
        return self::getTranslatedContent(self::getData(new self(), [
            'where_arr' => ['is_walletable' => '1'],
            'with_relations' => ['translations'],
        ]), session('locale'));
    }

    public static function getWalletableCurrencies()
    {
        $currency = self::where('is_walletable', 1)->get();

        return self::getTranslatedContent($currency, session('locale'));
    }

    public static function getCurrencies()
    {
        return self::getTranslatedContent(self::getData(new self(), [
            'with_relations' => ['translations']
        ]), session('locale'));
    }

    public static function getAllCurrencies()
    {
        return self::getTranslatedContent(self::all(), session('locale'));
    }

    public function appPaymentBanks()
    {
        return $this->hasMany(AppPaymentBank::class);
    }

    public function appWalletDailies()
    {
        return $this->hasMany(DailyAppWallet::class);
    }

    public function mtGroups()
    {
        return $this->hasMany(MtGroup::class);
    }

    public function appWallets()
    {
        return $this->hasMany(AppWallet::class);
    }

    public function reqTransactions()
    {
        return $this->hasMany(Transaction::class, 'req_currency');
    }

    public function recTransactions()
    {
        return $this->hasMany(Transaction::class, 'rec_currency');
    }

    public function reqTransactionLogs()
    {
        return $this->hasMany(TransactionLog::class, 'req_currency');
    }

    public function recTransactionsLogs()
    {
        return $this->hasMany(TransactionLog::class, 'rec_currency');
    }

    public function reqTemporaryFunds()
    {
        return $this->hasMany(TemporaryFund::class, 'req_currency');
    }

    public function recTemporaryFunds()
    {
        return $this->hasMany(TemporaryFund::class, 'rec_currency');
    }

    public function siteBankingDetails()
    {
        return $this->hasMany(SiteBankingDetail::class);
    }
}
