<?php

namespace App\Models\MTSync\Real;

use App\Enums\DatabaseConnectionsEnum;
use App\MetaTrader\MetaTrader4;
use App\MetaTrader\MetaTrader5;
use App\Models\MtAccount;
use App\Traits\CalculatedAttributes;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MTRealAccount extends BaseModel
{
    use CalculatedAttributes;

    protected $connection = 'meta_trader_real';

    protected $table = 'accounts';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'login' => 'integer',
        'mt_account_id' => 'integer',
        'profit' => 'float',
        'time' => 'datetime',
    ];

    public function isMt5(): bool
    {
        return $this->trading_platform == 'mt5';
    }

    public function isMt4(): bool
    {
        return $this->trading_platform == 'mt4';
    }

    public function mtAccount(): BelongsTo
    {
        return $this->setConnection(DatabaseConnectionsEnum::INGOT_BROKERS->value)
            ->belongsTo(MtAccount::class, 'mt_account_id');
    }

    public function mt5Positions(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasMany(MT5Position::class, 'account_id');
    }

    public function mt5Deals(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasMany(MT5Deal::class, 'account_id');
    }

    public function lastMt5TradedDeal(): HasOne
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasOne(MT5Deal::class, 'account_id')
            ->whereIn('action', [0, 1])
            ->latest('time');
    }

    public function lastMt4TradedTrade(): HasOne
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasOne(MT4Trade::class, 'account_id')
            ->whereIn('action', [0, 1])
            ->latest('close_time');
    }

    public function mt5Orders(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasMany(MT5Order::class, 'account_id');
    }

    public function mt5OrderHistory(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasMany(MT5OrderHistory::class, 'account_id');
    }

    public function mt4Trades(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasMany(MT4Trade::class, 'account_id');
    }

    public function mt4OpenPosition(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasMany(MT4Trade::class, 'account_id')
            ->where('close_time', MT4Trade::OPENED_TRADE_DATE);
    }

    public function mt4Daily(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasMany(MT4Daily::class, 'account_id');
    }

    public function mt5Daily(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasMany(MT5Daily::class, 'account_id');
    }

    public function latestMt5Daily(): HasOne
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasOne(MT5Daily::class, 'account_id')
            ->latest('time');
    }

    public function latestMt4Daily(): HasOne
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasOne(MT4Daily::class, 'account_id')
            ->latest('time');
    }

    public function mtUser(): HasOne
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasOne(MTRealUser::class, 'account_id');
    }

    public static function getAccountsDetails($mt_accounts)
    {
        $select = ['balance', 'login', 'credit', 'marginfree', 'freemargin'];
        $data = [];

        foreach ($mt_accounts as $platform => $account_list) {
            if ($platform == 'mt5') {
                foreach ($account_list as $account) {
                    $mt5 = new MetaTrader5();
                    $mt_account_information = $mt5->getAccountInformation($account->login, $account?->mtGroup);
                    $result = json_decode((string) $mt_account_information, true);
                    if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                        foreach ($result['data'] as $key => $value) {
                            $new_key = strtolower($key);
                            if (in_array($new_key, $select)) {
                                if ($new_key == 'marginfree') {
                                    $new_key = 'free_margin';
                                }
                                $data[$account->id][$new_key] = $value;
                            }
                        }
                    }
                }
            } else {
                foreach ($account_list as $account) {
                    $mt4 = new MetaTrader4();
                    $mt_account_information = $mt4->getAccountInformation($account->login, $account?->mtGroup);
                    $result = json_decode((string) $mt_account_information, true);
                    if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                        foreach ($result['data'] as $key => $value) {
                            $new_key = strtolower($key);
                            if (in_array($new_key, $select)) {
                                if ($new_key == 'freemargin') {
                                    $new_key = 'free_margin';
                                }

                                $data[$account->id][$new_key] = $value;
                            }
                        }
                    }
                }
            }
        }

        return $data;
    }

    public static function getAccountInformation($mt_account)
    {
        $select = ['balance', 'login', 'credit', 'marginfree', 'freemargin'];
        $data = [];
        $platform = $mt_account->mtGroup->tradingServer->tradingPlatform->name ?? null;

        if ($platform == 'mt5') {
            $mt5 = new MetaTrader5();
            $mt_account_information = $mt5->getAccountInformation($mt_account->login, $mt_account?->mtGroup);
            $result = json_decode((string) $mt_account_information, true);
            if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                foreach ($result['data'] as $key => $value) {
                    $new_key = strtolower($key);
                    if (in_array($new_key, $select)) {
                        if ($new_key == 'marginfree') {
                            $new_key = 'free_margin';
                        }
                        $data[$new_key] = $value;
                    }
                }
            }
        } elseif ($platform == 'mt4') {
            $mt4 = new MetaTrader4();
            $mt_account_information = $mt4->getAccountInformation($mt_account->login, $mt_account?->mtGroup);
            $result = json_decode((string) $mt_account_information, true);
            if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                foreach ($result['data'] as $key => $value) {
                    $new_key = strtolower($key);
                    if (in_array($new_key, $select)) {
                        if ($new_key == 'freemargin') {
                            $new_key = 'free_margin';
                        }

                        $data[$new_key] = $value;
                    }
                }
            }
        }

        return $data;
    }

    public static function getAccounts($filter = [])
    {
        $obj = new self();

        $select_arr = $filter['select_arr'] ?? [];
        $where_arr = $filter['where_arr'] ?? [];
        $where_in_arr = $filter['where_in_arr'] ?? [];
        $where_not_in_arr = $filter['where_not_in_arr'] ?? [];

        if ($select_arr) {
            $obj = $obj->select($select_arr);
        }

        if (!empty($where_arr)) {
            $obj = $obj->where($where_arr);
        }

        if (!empty($where_in_arr)) {
            foreach ($where_in_arr as $k => $v) {
                $obj = $obj->whereIn($k, $v);
            }
        }

        if (!empty($where_not_in_arr)) {
            foreach ($where_not_in_arr as $k => $v) {
                $obj = $obj->whereNotIn($k, $v);
            }
        }

        return $obj;
    }

    public static function accountsTotalProfit($application_id)
    {
        $mt5Profit = 0;
        $mt4Profit = 0;

        $accounts = MtAccount::query()
            ->realAccounts()
            ->where('application_id', $application_id)
            ->with(['mtGroup.tradingPlatform'])
            ->get();

        $accountsPerPlatform = [
            'mt4' => $accounts
                ->filter(fn ($a) => $a->mtGroup?->tradingPlatform?->name === 'mt4')
                ->pluck('id')
                ->unique()
                ->values()
                ->toArray(),

            'mt5' => $accounts
                ->filter(fn ($a) => $a->mtGroup?->tradingPlatform?->name === 'mt5')
                ->pluck('id')
                ->unique()
                ->values()
                ->toArray(),
        ];

        if (empty($accountsPerPlatform['mt4']) && empty($accountsPerPlatform['mt5'])) {
            return 0;
        }

        $pgsql = config('database.connections.meta_trader_real.driver') === 'pgsql';
        $profit = $pgsql ? 'profit::numeric' : 'profit';

        if (!empty($accountsPerPlatform['mt5'])) {
            $mt5RealAccountIds = self::query()
                ->whereIn('mt_account_id', $accountsPerPlatform['mt5'])
                ->pluck('id')
                ->toArray();

            $mt5Profit = MT5Deal::query()
                ->whereIn('account_id', $mt5RealAccountIds)
                ->whereIn('action', [0, 1])
                ->where('entry', 1)
                ->selectRaw("COALESCE(SUM({$profit}), 0) as total")
                ->value('total');
        }

        if (!empty($accountsPerPlatform['mt4'])) {
            $mt4RealAccountIds = self::query()
                ->whereIn('mt_account_id', $accountsPerPlatform['mt4'])
                ->pluck('id')
                ->toArray();

            $mt4Profit = MT4Trade::query()
                ->whereIn('account_id', $mt4RealAccountIds)
                ->whereIn('action', [0, 1])
                ->selectRaw("COALESCE(SUM({$profit}), 0) as total")
                ->value('total');
        }

        return $mt5Profit + $mt4Profit;
    }

    public static function calculateAgentCommissions($application_id)
    {
        $dealsPagination = $tradesPagination = $totalCommission = 0;
        $pagination = 500;

        // chunk the relations to avoid memory issues
        $mtAccounts = MtAccount::query()->with([
            'metaTraderRealAccount.mt5Deals' => function ($q) use ($pagination) {
                $q->limit($pagination);
            },
            'metaTraderRealAccount.mt4Trades' => function ($q) use ($pagination) {
                $q->limit($pagination);
            },
        ])->where('application_id', $application_id)->pluck('login')->toArray();

        foreach ($mtAccounts as $mtAccount) {
            if (!$mtAccount->metaTraderRealAccount) {
                continue;
            }

            if ($mtAccount->metaTraderRealAccount->isMt5()) {
                $sumQuery = $mtAccount->metaTraderRealAccount->mt5Deals->sum('commission');
                $totalCommission += $sumQuery;
                while ($sumQuery > 0) {
                    $totalCommission += $sumQuery;
                    $dealsPagination += $pagination;
                    $sumQuery = $mtAccount->metaTraderRealAccount->mt5Deals()->skip($dealsPagination)->take($pagination)->where('comment', 'like', '%agent%')->sum('commission');
                    $totalCommission += $sumQuery;
                }
            } else {
                $sumQuery = $mtAccount->metaTraderRealAccount->mt4Trades->where('comment', 'like', '%agent%')->sum('commission');
                $totalCommission += $sumQuery;
                while ($sumQuery > 0) {
                    $totalCommission += $sumQuery;
                    $tradesPagination += $pagination;
                    $sumQuery = $mtAccount->metaTraderRealAccount->mt4Trades()->skip($tradesPagination)->take($pagination)->where('comment', 'like', '%agent%')->sum('commission');
                    $totalCommission += $sumQuery;
                }
            }

            $dealsPagination = $tradesPagination = 0;
        }

        return $totalCommission;
    }

    public function firstMt5Deposit(): HasOne
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasOne(MT5Deal::class, 'account_id')
            ->where('action', 2)
            ->where('profit', '>', 0)
            ->oldestOfMany('time');
    }

    public function firstMt4Deposit(): HasOne
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasOne(MT4Trade::class, 'account_id')
            ->where('action', 6)
            ->where('profit', '>', 0)
            ->oldestOfMany('open_time');
    }

    public static function getTotalDeposits($applicationId): float
    {
        if (empty($applicationId)) {
            return 0;
        }
        $mt5Deposits = $mt4Deposits = 0;

        $accounts = MtAccount::query()
            ->realAccounts()
            ->where('application_id', $applicationId)
            ->with(['mtGroup.tradingPlatform'])
            ->get();

        $accountsPerPlatform = [
            'mt4' => $accounts
                ->filter(fn ($a) => $a->mtGroup?->tradingPlatform?->name === 'mt4')
                ->pluck('id')
                ->unique()
                ->values()
                ->toArray(),

            'mt5' => $accounts
                ->filter(fn ($a) => $a->mtGroup?->tradingPlatform?->name === 'mt5')
                ->pluck('id')
                ->unique()
                ->values()
                ->toArray(),
        ];

        if (empty($accountsPerPlatform['mt4']) && empty($accountsPerPlatform['mt5'])) {
            return 0;
        }

        $pgsql = config('database.connections.meta_trader_real.driver') === 'pgsql';
        $profit = $pgsql ? 'profit::numeric' : 'profit';

        if (!empty($accountsPerPlatform['mt5'])) {
            $mt5Deposits = MT5Deal::query()
                ->whereIntegerInRaw('account_id', $accountsPerPlatform['mt5'])
                ->whereIn('comment', ['Deposit'])
                ->selectRaw("COALESCE(SUM({$profit}), 0) as total")
                ->value('total');
        }

        if (!empty($accountsPerPlatform['mt4'])) {
            $mt4Deposits = MT4Trade::query()
                ->whereIntegerInRaw('account_id', $accountsPerPlatform['mt4'])
                ->whereIn('comment', ['Deposit'])
                ->selectRaw("COALESCE(SUM({$profit}), 0) as total")
                ->value('total');
        }

        return $mt4Deposits + $mt5Deposits;
    }

    public function historicalEquityBatch(array $dates): array
    {
        $query = $this->equityHistory();
        $conn = $query->getQuery()->getConnection()->getName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';

        $dateColumn = 'time';
        $dateExpr = $pgsql ? "{$dateColumn}::date" : "DATE({$dateColumn})";

        return $query
            ->whereRaw("{$dateExpr} IN (" . implode(',', array_fill(0, count($dates), '?')) . ')', $dates)
            ->get()
            ->keyBy(fn ($item) => \Carbon\Carbon::parse($item->time)->toDateString())
            ->toArray();
    }

    public function equityHistory(): HasMany
    {
        if ($this->isMt5()) {
            return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
                ->hasMany(MT5Daily::class, 'account_id');
        }

        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->hasMany(MT4Daily::class, 'account_id');
    }
}
