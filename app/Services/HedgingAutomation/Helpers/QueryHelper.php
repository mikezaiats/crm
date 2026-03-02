<?php

namespace App\Services\HedgingAutomation\Helpers;

use App\Enums\MetaTrader5Enum;
use App\Models\Application;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Transaction;

class QueryHelper
{
    protected const MT_CONNECTION = 'meta_trader_real';

    /**
     * Get all referred client application IDs for an IB.
     */
    public function getReferredClientApplicationIds(int $ibApplicationId): array
    {
        return Application::query()
            ->whereHas('appRelation.parentApplication', fn ($q) => $q->where('id', $ibApplicationId))
            ->pluck('id')
            ->toArray();
    }

    /**
     * Get IB MT accounts (agent type) with their trading platform (source).
     * Returns array with 'mt4' and 'mt5' keys containing login arrays.
     */
    public function getMtAccounts(int $applicationId): array
    {
        $accounts = MtAccount::query()
            ->where('application_id', $applicationId)
            ->whereHas(
                'mtGroup',
                fn ($q) => $q->whereIn('account_type', MtGroup::AGENT_ACCOUNT_TYPES)
            )
            ->with(['mtGroup.tradingPlatform:id,name'])
            ->get();

        return [
            'mt4' => $accounts
                ->filter(fn ($a) => $a->mtGroup?->tradingPlatform?->name === 'mt4')
                ->pluck('login')
                ->unique()
                ->values()
                ->toArray(),

            'mt5' => $accounts
                ->filter(fn ($a) => $a->mtGroup?->tradingPlatform?->name === 'mt5')
                ->pluck('login')
                ->unique()
                ->values()
                ->toArray(),
        ];
    }

    /**
     * Get MT account logins for given application IDs.
     */
    public function getMetaAccountIdForApplications(array $applicationIds): array
    {
        $mtAccounts = MtAccount::query()
            ->realAccounts()
            ->whereIn('application_id', $applicationIds)
            ->pluck('id')
            ->toArray();

        return MTRealAccount::query()
            ->whereIn('mt_account_id', $mtAccounts)
            ->pluck('id')
            ->toArray();
    }

    /**
     * Get commission transaction count from MT tables within a date range.
     */
    public function getCommissionTransactionCount(array $ibAccounts, $startDate, $endDate): int
    {
        $count = 0;

        // MT5: Commission actions are 11 (agent monthly) and 18 (agent)
        if (!empty($ibAccounts['mt5'])) {
            $count += MT5Deal::query()
                ->whereIn('login', $ibAccounts['mt5'])
                ->whereIn('action', array_keys(MetaTrader5Enum::AGENT_COMMISSION_DEAL_ACTION))
                ->whereBetween('time', [$startDate, $endDate])
                ->count();
        }

        // MT4: Commission is identified by action=6 and comment like 'agent%' or 'rebate%'
        if (!empty($ibAccounts['mt4'])) {
            $count += MT4Trade::query()
                ->whereIn('login', $ibAccounts['mt4'])
                ->where('action', 6)
                ->where('close_time', '>', MT4Trade::OPENED_TRADE_DATE)
                ->whereBetween('close_time', [$startDate, $endDate])
                ->where(function ($q) {
                    $q->where('comment', 'like', 'agent%')
                        ->orWhere('comment', 'like', 'rebate%');
                })
                ->count();
        }

        return $count;
    }

    /**
     * Get total commission amount from MT tables within a date range.
     */
    public function getCommissionTotalAmount(array $ibAccounts, $startDate = null, $endDate = null): float
    {
        $totalAmount = 0;

        // MT5: Commission actions are 11 (agent monthly) and 18 (agent)
        if (!empty($ibAccounts['mt5'])) {
            $query = MT5Deal::query()
                ->whereIn('login', $ibAccounts['mt5'])
                ->whereIn('action', array_keys(MetaTrader5Enum::AGENT_COMMISSION_DEAL_ACTION));

            if ($startDate && $endDate) {
                $query->whereBetween('time', [$startDate, $endDate]);
            }

            $totalAmount += $query->sum('profit');
        }

        // MT4: Commission is identified by action=6 and comment like 'agent%' or 'rebate%'
        if (!empty($ibAccounts['mt4'])) {
            $query = MT4Trade::query()
                ->whereIn('login', $ibAccounts['mt4'])
                ->where('action', 6)
                ->where('close_time', '>', MT4Trade::OPENED_TRADE_DATE)
                ->where(function ($q) {
                    $q->where('comment', 'like', 'agent%')
                        ->orWhere('comment', 'like', 'rebate%');
                });

            if ($startDate && $endDate) {
                $query->whereBetween('close_time', [$startDate, $endDate]);
            }

            $totalAmount += $query->sum('profit');
        }

        return $totalAmount;
    }

    /**
     * Calculate net deposits (deposits - withdrawals) for given clients.
     */
    public function calculateNetDepositsForClients(array $clientIds): float
    {
        $deposits = Transaction::query()
            ->whereIn('application_id', $clientIds)
            ->whereHas('transactionType', function ($q) {
                $q->where('key', strtolower(Transaction::DEPOSIT));
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->sum('rec_amount');

        $withdrawals = Transaction::query()
            ->whereIn('application_id', $clientIds)
            ->whereHas('transactionType', function ($q) {
                $q->where('key', strtolower(Transaction::WITHDRAW));
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->sum('rec_amount');

        $refunds = Transaction::query()
            ->whereIn('application_id', $clientIds)
            ->whereHas('transactionType', function ($q) {
                $q->where('name', strtolower(Transaction::REFUND));
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->sum('rec_amount');

        return ($deposits + $refunds) - $withdrawals;

    }

    /**
     * Get total trading volume for accounts within a date range (supports MT4 and MT5).
     */
    public function getTradingVolume(array $clientsMetaIds, int $days, int $offsetDays = 0): float
    {
        if (empty($clientsMetaIds)) {
            return 0;
        }

        $startDate = now()->subDays($days);
        $endDate = $offsetDays > 0 ? now()->subDays($offsetDays) : now();
        // Get accounts with platform info
        $accounts = MTRealAccount::query()
            ->whereIn('id', $clientsMetaIds)
            ->get();

        $mt4MetaIds = $accounts->where('trading_platform', 'mt4')->pluck('id')->toArray();
        $mt5MetaIds = $accounts->where('trading_platform', 'mt5')->pluck('id')->toArray();

        $totalVolume = 0;
        $pgsql = config('database.connections.' . self::MT_CONNECTION . '.driver') === 'pgsql';
        $volume = $pgsql ? 'volume::numeric' : 'volume';

        if (!empty($mt5MetaIds)) {
            $totalVolume += MT5Deal::query()
                ->whereIn('account_id', $mt5MetaIds)
                ->whereIn('action', [0, 1])
                ->whereBetween('time', [$startDate, $endDate])
                ->selectRaw("SUM({$volume}) as total")
                ->value('total') ?? 0;
        }

        if (!empty($mt4MetaIds)) {
            $totalVolume += MT4Trade::query()
                ->whereIn('account_id', $mt4MetaIds)
                ->whereIn('action', [0, 1])
                ->whereBetween('open_time', [$startDate, $endDate])
                ->selectRaw("SUM({$volume}) as total")
                ->value('total') ?? 0;
        }

        return $totalVolume;
    }

    /**
     * Get total number of trades.
     */
    public function getTotalTrades(array $clientsMetaIds): int
    {
        if (empty($clientsMetaIds)) {
            return 0;
        }

        $accounts = MTRealAccount::query()
            ->whereIn('id', $clientsMetaIds)
            ->get();

        $mt4MetaIds = $accounts->where('trading_platform', 'mt4')->pluck('id')->toArray();
        $mt5MetaIds = $accounts->where('trading_platform', 'mt5')->pluck('id')->toArray();

        $totalTrades = 0;

        if (!empty($mt5MetaIds)) {
            $totalTrades += MT5Deal::query()
                ->whereIn('account_id', $mt5MetaIds)
                ->whereIn('action', [0, 1])
                ->distinct('position_id')
                ->count('position_id');
        }

        if (!empty($mt4MetaIds)) {
            $totalTrades += MT4Trade::query()
                ->whereIn('account_id', $mt4MetaIds)
                ->whereIn('action', [0, 1])
                ->where('close_time', '!=', MT4Trade::OPENED_TRADE_DATE)
                ->count();
        }

        return $totalTrades;
    }

    /**
     * Get count of fully closed scalping trades.
     */
    public function getScalpingTradesCount(array $clientsMetaIds): int
    {
        if (empty($clientsMetaIds)) {
            return 0;
        }

        $accounts = MTRealAccount::query()
            ->whereIn('id', $clientsMetaIds)
            ->get();

        $mt4MetaIds = $accounts->where('trading_platform', 'mt4')->pluck('id')->toArray();
        $mt5MetaIds = $accounts->where('trading_platform', 'mt5')->pluck('id')->toArray();

        $totalScalpingTrades = 0;

        // MT5: Count fully closed scalping trades
        if (!empty($mt5MetaIds)) {
            $totalScalpingTrades += $this->getMT5FullyClosedScalpingCount($mt5MetaIds);
        }

        // MT4: Count fully closed scalping trades
        if (!empty($mt4MetaIds)) {
            $totalScalpingTrades += $this->getMT4FullyClosedScalpingCount($mt4MetaIds);
        }

        return $totalScalpingTrades;
    }

    /**
     * Get scalping volume (fully closed positions within threshold time) - supports MT4 and MT5.
     */
    public function getScalpingVolume(array $clientsMetaIds, int $days): float
    {
        if (empty($clientsMetaIds)) {
            return 0;
        }

        $accounts = MTRealAccount::query()
            ->whereIn('id', $clientsMetaIds)
            ->get();

        $mt4MetaIds = $accounts->where('trading_platform', 'mt4')->pluck('id')->toArray();
        $mt5MetaIds = $accounts->where('trading_platform', 'mt5')->pluck('id')->toArray();

        $totalScalpingVolume = 0;

        // MT5: Get fully closed scalping trades
        if (!empty($mt5MetaIds)) {
            $totalScalpingVolume += $this->getMT5FullyClosedScalpingVolume($mt5MetaIds, $days);
        }

        // MT4: Get fully closed scalping trades
        if (!empty($mt4MetaIds)) {
            $totalScalpingVolume += $this->getMT4FullyClosedScalpingVolume($mt4MetaIds, $days);
        }

        return $totalScalpingVolume;
    }

    /**
     * Get MT5 fully closed scalping trades count.
     */
    public function getMT5FullyClosedScalpingCount(array $mt5MetaIds): int
    {
        // fetch all buy and sell deals for the accounts
        $deals = MT5Deal::query()
            ->select([
                'position_id',
                'entry',
                'volume',
                'time',
            ])
            ->whereIn('account_id', $mt5MetaIds)
            ->whereIn('action', ['0', '1']) // buy and sell
            ->orderBy('time')
            ->get()
            ->groupBy('position_id');

        $scalpingCount = 0;

        foreach ($deals as $positionId => $positionDeals) {
            // opening deal (entry = 0)
            $openDeal = $positionDeals->firstWhere('entry', '0');

            if (!$openDeal) {
                continue;
            }

            $openingVolume = (float) $openDeal->volume;
            $openingTime = strtotime($openDeal->time);

            // closing deals (entry = 1)
            $closingDeals = $positionDeals->where('entry', '1');
            if ($closingDeals->isEmpty()) {
                continue;
            }

            // sum of all closing volumes
            $totalClosedVolume = $closingDeals->sum('volume');

            // position must be fully closed
            if ($totalClosedVolume < $openingVolume) {
                continue;
            }

            // time when the position became fully closed (last closing deal)
            $finalCloseDeal = $closingDeals->sortBy('time')->last();
            $finalCloseTime = strtotime($finalCloseDeal->time);

            $diffMinutes = ($finalCloseTime - $openingTime) / 60;

            if ($diffMinutes >= 0 && $diffMinutes <= 2) {
                $scalpingCount++;
            }
        }

        return $scalpingCount;
    }

    /**
     * Get MT4 fully closed scalping trades count.
     */
    public function getMT4FullyClosedScalpingCount(array $mt4MetaIds): int
    {
        $pgsql = config('database.connections.' . self::MT_CONNECTION . '.driver') === 'pgsql';
        $diffExpr = $pgsql
            ? 'EXTRACT(EPOCH FROM (close_time - open_time)) / 60'
            : 'TIME_TO_SEC(TIMEDIFF(close_time, open_time)) / 60';

        return MT4Trade::query()
            ->whereIn('account_id', $mt4MetaIds)
            ->whereIn('action', [0, 1]) // buy or sell
            ->where('close_time', '!=', MT4Trade::OPENED_TRADE_DATE)
            ->whereRaw("{$diffExpr} <= ?", [2])
            ->whereRaw("{$diffExpr} >= ?", [0])
            ->count();
    }

    /**
     * Get MT5 fully closed scalping volume.
     * A fully closed scalping trade is when a position is opened (entry=0) and fully closed (entry=1)
     * within the scalping time threshold.
     */
    public function getMT5FullyClosedScalpingVolume(array $mt5MetaIds, int $days): float
    {
        $startDate = now()->subDays($days);

        // Get opening deals (entry=0 means "In")
        $openingDeals = MT5Deal::query()
            ->whereIn('account_id', $mt5MetaIds)
            ->whereIn('action', [0, 1]) // buy or sell
            ->where('entry', 0) // In (opening)
            ->where('time', '>=', $startDate)
            ->get()
            ->keyBy('position_id');

        if ($openingDeals->isEmpty()) {
            return 0;
        }

        $positionIds = $openingDeals->pluck('position_id')->toArray();

        // Get closing deals (entry=1 means "Out" - full close)
        $closingDeals = MT5Deal::query()
            ->whereIn('account_id', $mt5MetaIds)
            ->whereIn('action', [0, 1]) // buy or sell
            ->where('entry', 1) // Out (full close, not partial)
            ->whereIn('position_id', $positionIds)
            ->where('time', '>=', $startDate)
            ->get();

        $scalpingVolume = 0;

        foreach ($closingDeals as $closeDeal) {
            $openDeal = $openingDeals->get($closeDeal->position_id);

            if (!$openDeal) {
                continue;
            }

            $openTime = strtotime($openDeal->time);
            $closeTime = strtotime($closeDeal->time);
            $diffMinutes = ($closeTime - $openTime) / 60;

            // If position was fully closed within scalping threshold
            if ($diffMinutes <= 2 && $diffMinutes >= 0) {
                $scalpingVolume += $closeDeal->volume;
            }
        }

        return $scalpingVolume;
    }

    /**
     * Get MT4 fully closed scalping volume.
     * MT4 trades are simpler - each trade record has open_time and close_time.
     */
    public function getMT4FullyClosedScalpingVolume(array $mt4MetaIds, int $days): float
    {
        $startDate = now()->subDays($days);
        $pgsql = config('database.connections.' . self::MT_CONNECTION . '.driver') === 'pgsql';
        $volume = $pgsql ? 'volume::numeric' : 'volume';
        $diffExpr = $pgsql
            ? 'EXTRACT(EPOCH FROM (close_time - open_time)) / 60'
            : 'TIME_TO_SEC(TIMEDIFF(close_time, open_time)) / 60';

        // Get fully closed trades (close_time != OPENED_TRADE_DATE means closed)
        // within the scalping time threshold
        return MT4Trade::query()
            ->whereIn('account_id', $mt4MetaIds)
            ->whereIn('action', [0, 1]) // buy or sell
            ->where('close_time', '!=', MT4Trade::OPENED_TRADE_DATE)
            ->where('open_time', '>=', $startDate)
            ->whereRaw("{$diffExpr} <= ?", [2])
            ->whereRaw("{$diffExpr} >= ?", [0])
            ->selectRaw("SUM({$volume}) as total")
            ->value('total') ?? 0;
    }
}
