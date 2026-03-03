<?php

namespace App\Traits;

use App\Enums\MetaTrader5Enum;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

trait CalculatedAttributes
{
    public function mtProfitExpert()
    {
        if ($this->isMt4()) {
            $model = $this->mt4Trades();
        } else {
            $model = $this->mt5Deals();
        }

        $pgsql = config("database.connections.{$this->getConnectionName()}.driver") === 'pgsql';
        $volume = $pgsql ? 'volume::numeric' : 'volume';

        $query = $model
            ->select(DB::raw('SUM(profit) as total_profit'), DB::raw("SUM({$volume}) as total_volume"))
            ->whereIn('action', ['0', '1']);

        if ($this->isMt4()) {
            $query->where($pgsql ? 'comment' : 'reason', '1');
        } else {
            $query->where('reason', '1');
        }

        return $query->first();
    }

    public function historicalEquity($date = null)
    {
        if (!$date) {
            $date = date('Y-m-d');
        }

        $date = Carbon::parse($date);

        if ($this->isMt4()) {
            return $this->mt4Daily()
                ->whereBetween('time', [$date->toDatetimeString(), $date->addDay()->toDatetimeString()])
                ->first();
        }

        return $this->mt5Daily()
            ->whereBetween('time', [$date->toDatetimeString(), $date->addDay()->toDatetimeString()])
            ->first();
    }

    public function mt4CommissionSummary($data = [])
    {
        $model = $this->mt4Trades()
            ->where('action', 6)
            ->where('comment', 'like', '%agent%')
            ->where('comment', 'like', '%rebate%');

        $pgsql = config("database.connections.{$this->getConnectionName()}.driver") === 'pgsql';
        $subDays30 = $pgsql ? "NOW() - INTERVAL '30 days'" : 'DATE_SUB(NOW(), INTERVAL 30 DAY)';
        $subDays7 = $pgsql ? "NOW() - INTERVAL '7 days'" : 'DATE_SUB(NOW(), INTERVAL 7 DAY)';
        $query = [];

        if (array_intersect(['all', 'total_commissions'], $data)) {
            $query[] = DB::raw('SUM(commission) as total_commissions');
        }
        if (array_intersect(['all', 'thirty_days_commissions'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN open_time >= {$subDays30} THEN commission ELSE 0 END) AS thirty_days_commissions");
        }
        if (array_intersect(['all', 'seven_days_commissions'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN open_time >= {$subDays7} THEN commission ELSE 0 END) AS seven_days_commissions");
        }

        return $model
            ->when(!empty($query), fn ($q) => $q->select($query))
            ->first();
    }

    public function mt5CommissionSummary($data = [])
    {
        $model = $this->mt5Deals()->whereIn('action', array_keys(MetaTrader5Enum::AGENT_COMMISSION_DEAL_ACTION));

        $pgsql = config("database.connections.{$this->getConnectionName()}.driver") === 'pgsql';
        $subDays30 = $pgsql ? "NOW() - INTERVAL '30 days'" : 'DATE_SUB(NOW(), INTERVAL 30 DAY)';
        $subDays7 = $pgsql ? "NOW() - INTERVAL '7 days'" : 'DATE_SUB(NOW(), INTERVAL 7 DAY)';
        $query = [];

        if (array_intersect(['all', 'total_commissions'], $data)) {
            $query[] = DB::raw('SUM(commission) as total_commissions');
        }
        if (array_intersect(['all', 'thirty_days_commissions'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN time >= {$subDays30} THEN commission ELSE 0 END) AS thirty_days_commissions");
        }
        if (array_intersect(['all', 'seven_days_commissions'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN time >= {$subDays7} THEN commission ELSE 0 END) AS seven_days_commissions");
        }

        return $model
            ->when(!empty($query), fn ($q) => $q->select($query))
            ->first();
    }

    public function mt4AccountTradesSummary($data = [])
    {
        $model = $this->mt4Trades();
        $pgsql = config("database.connections.{$this->getConnectionName()}.driver") === 'pgsql';
        $subDays30 = $pgsql ? "NOW() - INTERVAL '30 days'" : 'DATE_SUB(NOW(), INTERVAL 30 DAY)';
        $subDays7 = $pgsql ? "NOW() - INTERVAL '7 days'" : 'DATE_SUB(NOW(), INTERVAL 7 DAY)';
        $volume = $pgsql ? 'volume::numeric' : 'volume';
        $zero = $pgsql ? '0::numeric' : '0';
        $query = [];

        if (array_intersect(['all', 'total_trades_count'], $data)) {
            $query[] = DB::raw('COUNT(ticket) as total_trades_count');
        }
        if (array_intersect(['all', 'thirty_days_trades_count'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN open_time >= {$subDays30} THEN 1 ELSE 0 END) AS thirty_days_trades_count");
        }
        if (array_intersect(['all', 'seven_days_trades_count'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN open_time >= {$subDays7} THEN 1 ELSE 0 END) AS seven_days_trades_count");
        }
        if (array_intersect(['all', 'total_wining_trades_count'], $data)) {
            $query[] = DB::raw('SUM(CASE WHEN profit >= 0 THEN 1 ELSE 0 END) AS total_wining_trades_count');
        }
        if (array_intersect(['all', 'total_losing_trades_count'], $data)) {
            $query[] = DB::raw('SUM(CASE WHEN profit < 0 THEN 1 ELSE 0 END) AS total_losing_trades_count');
        }
        if (array_intersect(['all', 'avg_profitable_trades'], $data)) {
            $query[] = DB::raw('AVG(CASE WHEN profit >= 0 THEN profit ELSE 0 END) AS avg_profitable_trades');
        }
        if (array_intersect(['all', 'avg_losing_trades'], $data)) {
            $query[] = DB::raw('AVG(CASE WHEN profit < 0 THEN profit ELSE 0 END) AS avg_losing_trades');
        }
        if (array_intersect(['all', 'total_open_trades_vol'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN close_time = '1970-01-01 00:00:00' THEN {$volume} ELSE {$zero} END) AS total_open_trades_vol");
        }
        if (array_intersect(['all', 'total_closed_trades_vol'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN close_time > '1970-01-01 00:00:00' THEN {$volume} ELSE {$zero} END) AS total_closed_trades_vol");
        }

        return $model
            ->when(!empty($query), fn ($q) => $q->select($query))
            ->whereIn('action', ['0', '1'])
            ->first();
    }

    public function mt5AccountTradesSummary($data = [])
    {
        $model = $this->mt5Deals();
        $pgsql = config("database.connections.{$this->getConnectionName()}.driver") === 'pgsql';
        $subDays30 = $pgsql ? "NOW() - INTERVAL '30 days'" : 'DATE_SUB(NOW(), INTERVAL 30 DAY)';
        $subDays7 = $pgsql ? "NOW() - INTERVAL '7 days'" : 'DATE_SUB(NOW(), INTERVAL 7 DAY)';
        $volume = $pgsql ? 'volume::numeric' : 'volume';
        $zero = $pgsql ? '0::numeric' : '0';
        $query = [];

        if (array_intersect(['all', 'total_trades_count'], $data)) {
            $query[] = DB::raw('COUNT(Deal) as total_trades_count');
        }
        if (array_intersect(['all', 'thirty_days_trades_count'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN time >= {$subDays30} THEN 1 ELSE 0 END) AS thirty_days_trades_count");
        }
        if (array_intersect(['all', 'seven_days_trades_count'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN time >= {$subDays7} THEN 1 ELSE 0 END) AS seven_days_trades_count");
        }
        if (array_intersect(['all', 'total_wining_trades_count'], $data)) {
            $query[] = DB::raw('SUM(CASE WHEN profit >= 0 THEN 1 ELSE 0 END) AS total_wining_trades_count');
        }
        if (array_intersect(['all', 'total_losing_trades_count'], $data)) {
            $query[] = DB::raw('SUM(CASE WHEN profit < 0 THEN 1 ELSE 0 END) AS total_losing_trades_count');
        }
        if (array_intersect(['all', 'avg_profitable_trades'], $data)) {
            $avgExpr = 'AVG(CASE WHEN profit >= 0 THEN profit ELSE 0 END)';
            $avgProfitable = $pgsql ? "ROUND(({$avgExpr})::numeric, 2)" : "ROUND({$avgExpr}, 2)";
            $query[] = DB::raw("{$avgProfitable} AS avg_profitable_trades");
        }
        if (array_intersect(['all', 'avg_losing_trades'], $data)) {
            $avgExpr = 'AVG(CASE WHEN profit < 0 THEN profit ELSE 0 END)';
            $avgLosing = $pgsql ? "ROUND(({$avgExpr})::numeric, 2)" : "ROUND({$avgExpr}, 2)";
            $query[] = DB::raw("{$avgLosing} AS avg_losing_trades");
        }
        if (array_intersect(['all', 'total_closed_trades_vol'], $data)) {
            $innerExpr = "SUM(CASE WHEN entry = 1 THEN {$volume} ELSE {$zero} END) + SUM(CASE WHEN entry = 3 THEN {$volume} ELSE {$zero} END)/2";
            $closedVol = $pgsql ? "ROUND(({$innerExpr})::numeric, 2)" : "ROUND({$innerExpr}, 2)";
            $query[] = DB::raw("{$closedVol} as total_closed_trades_vol");
        }

        $open_positions = $this->getTotalMt5OpenPositions($this->login);

        $positions = $model
            ->when(!empty($query), fn ($q) => $q->select($query))
            ->whereIn('entry', ['1', '3'])
            ->first();

        if ($positions) {
            $positions->total_open_trades_vol = $open_positions->total;
        }

        return $positions;
    }

    public function getTotalMt5OpenPositions($login)
    {
        $model = $this->mt5Positions();
        $pgsql = config("database.connections.{$this->getConnectionName()}.driver") === 'pgsql';
        $volume = $pgsql ? 'Volume::numeric' : 'Volume';

        return $model->select(DB::raw("SUM({$volume}) AS total"))->where(['login' => $login])->first();
    }

    public function highestProfitableTrade()
    {
        if ($this->isMt5()) {
            $model = $this->mt5Deals();
        } else {
            $model = $this->mt4Trades();
        }

        return $model->whereIn('action', ['0', '1'])->orderBy('profit', 'Desc')->first();
    }

    public function accountHighestLosingTrade()
    {
        if ($this->isMt5()) {
            $model = $this->mt5Deals();
        } else {
            $model = $this->mt4Trades();
        }

        return $model->where('profit', '<', 0)
            ->whereIn('action', ['0', '1'])
            ->orderBy('profit', 'Asc')
            ->first();
    }

    public function mt4clientTransactionSummary($data = [])
    {
        $model = $this->mt4Trades();
        $pgsql = config("database.connections.{$this->getConnectionName()}.driver") === 'pgsql';
        $subDays30 = $pgsql ? "NOW() - INTERVAL '30 days'" : 'DATE_SUB(NOW(), INTERVAL 30 DAY)';
        $subDays7 = $pgsql ? "NOW() - INTERVAL '7 days'" : 'DATE_SUB(NOW(), INTERVAL 7 DAY)';
        $query = [];

        if (array_intersect(['all', 'total_deposits'], $data)) {
            $query[] = DB::raw('SUM(CASE WHEN profit > 0 AND comment LIKE \'Deposit%\' THEN profit ELSE 0 END) AS total_deposits');
        }

        if (array_intersect(['all', 'thirty_days_deposits'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN open_time >= {$subDays30} AND profit > 0 AND comment LIKE 'Deposit%' THEN profit ELSE 0 END) AS thirty_days_deposits");
        }

        if (array_intersect(['all', 'seven_days_deposits'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN open_time >= {$subDays7} AND profit > 0 AND comment LIKE 'Deposit%' THEN profit ELSE 0 END) AS seven_days_deposits");
        }

        if (array_intersect(['all', 'total_withdraws'], $data)) {
            $query[] = DB::raw('SUM(CASE WHEN profit < 0 AND comment LIKE \'Withdrawal%\' THEN profit ELSE 0 END) AS total_withdraws');
        }

        if (array_intersect(['all', 'thirty_days_withdraws'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN open_time >= {$subDays30} AND profit < 0 AND comment LIKE 'Withdrawal%' THEN profit ELSE 0 END) AS thirty_days_withdraws");
        }

        if (array_intersect(['all', 'seven_days_withdraws'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN open_time >= {$subDays7} AND profit < 0 AND comment LIKE 'Withdrawal%' THEN profit ELSE 0 END) AS seven_days_withdraws");
        }

        return $model
            ->where('action', '6')
            ->where('comment', 'not like', '%' . 'agent' . '%')
            ->where('comment', 'not like', '%' . 'rebate' . '%')
            ->when(!empty($query), fn ($q) => $q->select($query))
            ->first();
    }

    public function mt5clientTransactionSummary($data = [])
    {
        $model = $this->mt5Deals();
        $pgsql = config("database.connections.{$this->getConnectionName()}.driver") === 'pgsql';
        $subDays30 = $pgsql ? "NOW() - INTERVAL '30 days'" : 'DATE_SUB(NOW(), INTERVAL 30 DAY)';
        $subDays7 = $pgsql ? "NOW() - INTERVAL '7 days'" : 'DATE_SUB(NOW(), INTERVAL 7 DAY)';
        $query = [];

        if (array_intersect(['all', 'total_deposits'], $data)) {
            $query[] = DB::raw('SUM(CASE WHEN profit > 0 AND comment LIKE \'Deposit%\' THEN profit ELSE 0 END) AS total_deposits');
        }

        if (array_intersect(['all', 'thirty_days_deposits'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN time >= {$subDays30} AND profit > 0 AND comment LIKE 'Deposit%' THEN profit ELSE 0 END) AS thirty_days_deposits");
        }

        if (array_intersect(['all', 'seven_days_deposits'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN time >= {$subDays7} AND profit > 0 AND comment LIKE 'Deposit%' THEN profit ELSE 0 END) AS seven_days_deposits");
        }

        if (array_intersect(['all', 'total_withdraws'], $data)) {
            $query[] = DB::raw('SUM(CASE WHEN profit < 0 AND comment LIKE \'Withdrawal%\' THEN profit ELSE 0 END) AS total_withdraws');
        }

        if (array_intersect(['all', 'thirty_days_withdraws'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN time >= {$subDays30} AND profit < 0 AND comment LIKE 'Withdrawal%' THEN profit ELSE 0 END) AS thirty_days_withdraws");
        }

        if (array_intersect(['all', 'seven_days_withdraws'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN time >= {$subDays7} AND profit < 0 AND comment LIKE 'Withdrawal%' THEN profit ELSE 0 END) AS seven_days_withdraws");
        }

        return $model->where('action', '2')
            ->where('comment', 'not like', '%' . 'agent' . '%')
            ->where('comment', 'not like', '%' . 'rebate' . '%')
            ->when(!empty($query), fn ($q) => $q->select($query))
            ->first();
    }

    public function mt4ProfitSummary($data = [])
    {
        $model = $this->mt4Trades();
        $pgsql = config("database.connections.{$this->getConnectionName()}.driver") === 'pgsql';
        $subDays30 = $pgsql ? "NOW() - INTERVAL '30 days'" : 'DATE_SUB(NOW(), INTERVAL 30 DAY)';
        $subDays7 = $pgsql ? "NOW() - INTERVAL '7 days'" : 'DATE_SUB(NOW(), INTERVAL 7 DAY)';
        $query = [];

        if (array_intersect(['all', 'total_profit'], $data)) {
            $query[] = DB::raw('SUM(profit) AS total_profit');
        }

        if (array_intersect(['all', 'thirty_days_profit'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN open_time >= {$subDays30} THEN profit ELSE 0 END) AS thirty_days_profit");
        }

        if (array_intersect(['all', 'seven_days_profit'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN open_time >= {$subDays7} THEN profit ELSE 0 END) AS seven_days_profit");
        }

        return $model->whereIn('action', ['0', '1'])
            ->when(!empty($query), fn ($q) => $q->select($query))
            ->first();
    }

    public function mt5ProfitSummary($data = [])
    {
        $model = $this->mt5Deals();
        $pgsql = config("database.connections.{$this->getConnectionName()}.driver") === 'pgsql';
        $subDays30 = $pgsql ? "NOW() - INTERVAL '30 days'" : 'DATE_SUB(NOW(), INTERVAL 30 DAY)';
        $subDays7 = $pgsql ? "NOW() - INTERVAL '7 days'" : 'DATE_SUB(NOW(), INTERVAL 7 DAY)';
        $query = [];

        if (array_intersect(['all', 'total_profit'], $data)) {
            $query[] = DB::raw('SUM(profit) AS total_profit');
        }

        if (array_intersect(['all', 'thirty_days_profit'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN time >= {$subDays30} THEN profit ELSE 0 END) AS thirty_days_profit");
        }

        if (array_intersect(['all', 'seven_days_profit'], $data)) {
            $query[] = DB::raw("SUM(CASE WHEN time >= {$subDays7} THEN profit ELSE 0 END) AS seven_days_profit");
        }

        return $model
            ->whereIn('action', ['0', '1'])
            ->when(!empty($query), fn ($q) => $q->select($query))
            ->first();
    }

    public function mt5ProfitExpert()
    {
        $model = $this->mt5Deals();
        $pgsql = config("database.connections.{$this->getConnectionName()}.driver") === 'pgsql';
        $volume = $pgsql ? 'volume::numeric' : 'volume';

        return $model
            ->select(DB::raw('SUM(profit) as total_profit'), DB::raw("SUM({$volume}) as total_volume"))
            ->where('login', $this->login)
            ->where('reason', '1')
            ->whereIn('action', ['0', '1'])
            ->value('total_profit');
    }

    public function mt4ProfitExpert()
    {
        $model = $this->mt4Trades();
        $pgsql = config("database.connections.{$this->getConnectionName()}.driver") === 'pgsql';
        $volume = $pgsql ? 'volume::numeric' : 'volume';

        return $model
            ->select(DB::raw('SUM(profit) as total_profit'), DB::raw("SUM({$volume}) as total_volume"))
            ->where('login', $this->login)
            ->where($pgsql ? 'comment' : 'reason', '1')
            ->whereIn('action', ['0', '1'])
            ->value('total_profit');
    }

    public function getTransactions($filter = [])
    {
        if ($this->isMt5()) {
            $model = new MT5Deal();
            $query = $this->mt5Deals();
        } else {
            $model = new MT4Trade();
            $query = $this->mt4Trades();
        }

        $select_arr = $filter['select_arr'] ?? [];
        $where_arr = array_filter($filter['where_arr']) ?? [];
        $where_in_arr = $filter['where_in_arr'] ?? [];
        $where_not_in_arr = $filter['where_not_in_arr'] ?? [];
        $where_like_arr = $filter['where_like_arr'] ?? [];
        $where_not_like_arr = $filter['where_not_like_arr'] ?? [];

        if ($select_arr) {
            $query = $query->select($select_arr);
        }

        if (!empty($where_arr)) {
            $query = $query->where($where_arr);
        }

        if (!empty($where_in_arr)) {
            foreach ($where_in_arr as $k => $v) {
                $query = $query->whereIn($k, $v);
            }
        }

        if (!empty($where_not_in_arr)) {
            foreach ($where_not_in_arr as $k => $v) {
                $query = $query->whereNotIn($k, $v);
            }
        }

        if (!empty($where_like_arr)) {
            foreach ($where_like_arr as $k => $v) {
                if (!empty($v)) {
                    $query = $query->where(function ($q) use ($k, $v) {
                        foreach ($v as $key => $word) {
                            if (0 == $key) {
                                $q->where($k, 'like', '%' . $word . '%');
                            } else {
                                $q->orWhere($k, 'like', '%' . $word . '%');
                            }
                        }
                    });
                }
            }
        }

        if (!empty($where_not_like_arr)) {
            foreach ($where_not_like_arr as $k => $v) {
                if (!empty($v)) {
                    $query = $query->where(function ($q) use ($k, $v) {
                        foreach ($v as $key => $word) {
                            $q->where($k, 'not like', '%' . $word . '%');
                        }
                    });
                }
            }
        }

        return $query->orderBy($model->getKeyName(), 'desc');
    }

    public function getLastTradedDateCalculatedAttribute()
    {
        if ($this->isMt5()) {
            $lastTradedDate = $this->lastMt5TradedDeal?->time;
        } else {
            $lastTradedDate = $this->lastMt4TradedTrade?->close_time;
        }

        return $lastTradedDate;
    }

    public function lastCreditDateCalculated()
    {
        if ($this->isMt5()) {
            $lastCreditDate = $this->mt5Deals()
                ->whereIn('action', [3])
                ->orderByDesc('time')
                ->value('time');
        } else {
            $lastCreditDate = $this->mt4Trades()
                ->whereIn('action', [7])
                ->orderByDesc('open_time')
                ->value('open_time');
        }

        return $lastCreditDate;
    }

    public function totalDepositsCalculated()
    {
        if ($this->isMt5()) {
            $totalDeposits = $this->mt5Deals()
                ->where('comment', 'like', '%Deposit%')
                ->whereIn('action', [2])
                ->sum('profit');
        } else {
            $totalDeposits = $this->mt4Trades()
                ->where('comment', 'like', '%Deposit%')
                ->whereIn('action', [6])
                ->sum('profit');
        }

        return $totalDeposits;
    }

    public function totalWithdrawsCalculated()
    {
        if ($this->isMt5()) {
            $totalWithdraws = $this->mt5Deals()
                ->where('comment', 'like', '%Withdrawal%')
                ->where('profit', '<', 0)
                ->whereIn('action', [2])
                ->sum('profit');
        } else {
            $totalWithdraws = $this->mt4Trades()
                ->where('comment', 'like', '%Withdrawal%')
                ->where('profit', '<', 0)
                ->whereIn('action', [6])
                ->sum('profit');
        }

        return $totalWithdraws;
    }
}
