<?php

namespace App\Models\MTSync\Demo;

use App\Enums\DatabaseConnectionsEnum;
use App\Models\MtAccount;
use App\Traits\CalculatedAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MTDemoAccount extends Model
{
    use CalculatedAttributes;

    protected $connection = 'meta_trader_demo';

    protected $table = 'accounts';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'login' => 'integer',
        'mt_account_id' => 'integer',
        'profit' => 'float',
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
            ->belongsTo(MtAccount::class, 'mt_account_id', 'id');
    }

    public function mt5Positions(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasMany(MT5Position::class, 'account_id');
    }

    public function mt4OpenPosition(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasMany(MT4Trade::class, 'account_id')
            ->where('close_time', MT4Trade::OPENED_TRADE_DATE);
    }

    public function mt5Deals(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasMany(MT5Deal::class, 'account_id');
    }

    public function mt5Orders(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasMany(MT5Order::class, 'account_id');
    }

    public function mt5OrderHistory(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasMany(MT5OrderHistory::class, 'account_id');
    }

    public function mt4Trades(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasMany(MT4Trade::class, 'account_id');
    }

    public function lastMt5TradedDeal(): HasOne
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasOne(MT5Deal::class, 'account_id')
            ->whereIn('action', [0, 1])
            ->latest('time');
    }

    public function lastMt4TradedTrade(): HasOne
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasOne(MT4Trade::class, 'account_id')
            ->whereIn('action', [0, 1])
            ->latest('close_time');
    }

    public function mt4Daily(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasMany(MT4Daily::class, 'account_id');
    }

    public function mt5Daily(): HasMany
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasMany(MT5Daily::class, 'account_id');
    }

    public function latestMt5Daily(): HasOne
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasOne(MT5Daily::class, 'account_id')
            ->latest('time');
    }

    public function latestMt4Daily(): HasOne
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasOne(MT4Daily::class, 'account_id')
            ->latest('time');
    }

    public function mtUser(): HasOne
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasOne(MTDemoUser::class, 'account_id');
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
            return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
                ->hasMany(MT5Daily::class, 'account_id');
        }

        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->hasMany(MT4Daily::class, 'account_id');
    }
}
