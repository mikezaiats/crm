<?php

namespace App\Models\MTSync\Real;

use App\Enums\MetaTrader5Enum;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MT5Deal extends Model
{
    protected $connection = 'meta_trader_real';

    protected $table = 'mt5_deals';

    protected $primaryKey = 'deal';

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function account(): BelongsTo
    {
        return $this->belongsTo(MTRealAccount::class, 'account_id');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    /**
     * Get MT5 volume lots expression.
     * Formula: SUM(entry=1 volumes) + SUM(entry=3 volumes)/2
     */
    protected static function mt5VolumeLotsSql(string $column, string $alias): \Illuminate\Database\Query\Expression
    {
        $conn = (new static())->getConnectionName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';
        $volume = $pgsql ? "{$column}::numeric" : $column;
        $zero = $pgsql ? '0::numeric' : '0';
        $innerExpr = "SUM(CASE WHEN entry = 1 THEN {$volume} ELSE {$zero} END) + SUM(CASE WHEN entry = 3 THEN {$volume} ELSE {$zero} END)/2";
        $expr = $pgsql ? "ROUND(({$innerExpr})::numeric, 2)" : "ROUND({$innerExpr}, 2)";

        return DB::raw("{$expr} AS {$alias}");
    }

    public static function getScalpingTrades($filter = [], $allowedTime = 10)
    {
        $select_arr = $filter['select_arr'] ?? [];
        $where_arr = $filter['where_arr'] ?? [];
        $where_in_arr = $filter['where_in_arr'] ?? [];
        $group_by = $filter['group_by'] ?? null;

        $obj = new self();

        if ($select_arr) {
            $obj = $obj->select($select_arr);
        }

        if (!empty($where_arr)) {
            $obj = $obj->where($where_arr);
        }

        if (!empty($where_in_arr)) {
            foreach ($where_in_arr as $k => $v) {
                if (count($v) > 30000) {
                    $obj = $obj->where(function ($q) use ($k, $v) {
                        foreach (array_chunk($v, 30000) as $i => $chunk) {
                            $i === 0 ? $q->whereIn($k, $chunk) : $q->orWhereIn($k, $chunk);
                        }
                    });
                } else {
                    $obj = $obj->whereIn($k, $v);
                }
            }
        }

        $obj = $obj->get();

        if (!empty($group_by)) {
            $obj = $obj->groupBy($group_by);
        }

        $deals = $obj->toArray();

        $scalpingData = [];
        foreach ($deals as $pID => $pData) {
            for ($i = 0; $i < count($pData); $i++) {
                $nextIndex = $i + 1;

                if (array_key_exists($nextIndex, $pData)) {
                    $baseTime = $pData[$i]['time'];
                    $dealTime = $pData[$nextIndex]['time'];
                    $diffTime = (strtotime($dealTime) - strtotime($baseTime)) / 60;

                    if ($diffTime < $allowedTime) {
                        $scalpingData[] = [
                            'login' => $pData[$i]['login'],
                            'ticket' => $pData[$i]['deal'] . '-' . $pData[$nextIndex]['deal'],
                            'symbol' => $pData[$nextIndex]['symbol'],
                            'position_id' => $pData[$nextIndex]['position_id'],
                            'action' => $pData[$nextIndex]['action'],
                            'volume' => $pData[$nextIndex]['volume'],
                            'open_time' => $pData[$i]['time'],
                            'open_price' => $pData[$i]['price'],
                            'close_time' => $pData[$nextIndex]['time'],
                            'close_price' => $pData[$nextIndex]['price'],
                            'profit' => $pData[$nextIndex]['profit'],
                        ];
                    }
                }
            }
        }

        return collect($scalpingData);
    }

    public static function getScalpingTrade($filter = [])
    {
        $select_arr = $filter['select_arr'] ?? [];
        $first_deal_id = $filter['deals_id']['before'] ?? null;
        $second_deal_id = $filter['deals_id']['after'] ?? null;

        $obj1 = new self();
        $first_deal = $obj1->select($select_arr)->where('deal', $first_deal_id)->first();

        $obj2 = new self();
        $second_deal = $obj2->select($select_arr)->where('deal', $second_deal_id)->first();

        $scalpingData = [
            'login' => $first_deal->login,
            'ticket' => $second_deal->position_id,
            'symbol' => $second_deal->symbol,
            'position_id' => $first_deal->deal . '-' . $second_deal->deal,
            'action' => $second_deal->action,
            'volume' => $second_deal->volume,
            'open_time' => $first_deal->time,
            'open_price' => $first_deal->price,
            'close_time' => $second_deal->time,
            'close_price' => $second_deal->price,
            'profit' => $second_deal->profit,
            'model' => get_class(new self()),
        ];

        return [
            'scalping_data' => $scalpingData,
            'first_deal' => $first_deal,
            'second_deal' => $second_deal,
        ];
    }

    public static function getTransactions($filter = [])
    {
        $select_arr = $filter['select_arr'] ?? [];
        $where_arr = array_filter($filter['where_arr'] ?? []);
        $where_in_arr = array_filter($filter['where_in_arr'] ?? []);
        $where_not_in_arr = $filter['where_not_in_arr'] ?? [];
        $where_like_arr = $filter['where_like_arr'] ?? [];
        $where_not_like_arr = $filter['where_not_like_arr'] ?? [];
        $group_by = $filter['group_by'] ?? null;

        $obj = new self();

        if ($select_arr) {
            $obj = $obj->select($select_arr);
        }

        if (!empty($where_arr)) {
            $obj = $obj->where($where_arr);
        }

        if (!empty($where_in_arr)) {
            foreach ($where_in_arr as $k => $v) {
                if (count($v) > 30000) {
                    $obj = $obj->where(function ($q) use ($k, $v) {
                        foreach (array_chunk($v, 30000) as $i => $chunk) {
                            $i === 0 ? $q->whereIn($k, $chunk) : $q->orWhereIn($k, $chunk);
                        }
                    });
                } else {
                    $obj = $obj->whereIn($k, $v);
                }
            }
        }

        if (!empty($where_not_in_arr)) {
            foreach ($where_not_in_arr as $k => $v) {
                if (count($v) > 30000) {
                    $obj = $obj->where(function ($q) use ($k, $v) {
                        foreach (array_chunk($v, 30000) as $chunk) {
                            $q->whereNotIn($k, $chunk);
                        }
                    });
                } else {
                    $obj = $obj->whereNotIn($k, $v);
                }
            }
        }

        if (!empty($where_like_arr)) {
            foreach ($where_like_arr as $k => $v) {
                if (!empty($v)) {
                    $obj = $obj->where(function ($q) use ($k, $v) {
                        foreach ($v as $key => $word) {
                            if ($key == 0) {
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
                    $obj = $obj->where(function ($q) use ($k, $v) {
                        foreach ($v as $key => $word) {
                            $q->where($k, 'not like', '%' . $word . '%');
                        }
                    });
                }
            }
        }

        if (!empty($group_by)) {
            $obj = $obj->groupBy($group_by);
        }

        return $obj->orderBy((new MT5Deal())->primaryKey);
    }

    /**
     * @param  array<string>  $mysqlFunctions  e.g. ['DAYOFYEAR'], ['MONTHNAME', 'YEAR']
     */
    private static function toPgsqlExtractUnit(string $mysqlFn): string
    {
        return match (strtoupper($mysqlFn)) {
            'DAYOFYEAR' => 'DOY',
            'DAYOFWEEK' => 'DOW',
            'MONTHNAME', 'MONTH' => 'MONTH',
            'YEAR' => 'YEAR',
            'DAY', 'DAYOFMONTH' => 'DAY',
            'HOUR' => 'HOUR',
            'MINUTE' => 'MINUTE',
            'WEEK' => 'WEEK',
            'QUARTER' => 'QUARTER',
            default => strtoupper($mysqlFn),
        };
    }

    public static function getCommissions($login, $filter = ['from_date' => '', 'to_date' => ''], $interval = 'monthly', $group_by_fn = [])
    {
        if (empty($filter['to_date'])) {
            $filter['to_date'] = date('Y-m-d H:s:i');
        }

        $where_part = [
            ['time', '>=', $filter['from_date']],
            ['time', '<=', $filter['to_date']],
            ['login', '=', $login],
        ];

        $query = self::query();
        $conn = $query->getConnection()->getName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';

        $query->addSelect(DB::raw('SUM(profit) AS total_commission'));

        if (count($group_by_fn) > 1) {
            $parts = array_map(fn ($p) => ($pgsql ? 'EXTRACT(' . self::toPgsqlExtractUnit($p) . ' FROM time)::text' : strtoupper($p) . '(time)'), $group_by_fn);
            $query->addSelect(DB::raw('CONCAT(' . implode(", '-', ", $parts) . ') AS date'));
        } else {
            $part = strtoupper($group_by_fn[0] ?? 'YEAR');
            $extractUnit = $pgsql ? self::toPgsqlExtractUnit($part) : $part;
            $extractExpr = $pgsql ? "EXTRACT({$extractUnit} FROM time)" : "{$part}(time)";
            $query->addSelect(DB::raw("{$extractExpr} AS date"));
        }

        return $query
            ->where($where_part)
            ->whereIn('action', array_keys(MetaTrader5Enum::AGENT_COMMISSION_DEAL_ACTION))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public static function getMonthlyDepositAndWithdrawal($login, $filter = ['from_date' => '', 'to_date' => ''], $group_by_fn = [])
    {
        if (empty($filter['to_date'])) {
            $filter['to_date'] = date('Y-m-d H:s:i');
        }

        $where_part = [
            ['action', '=', 2],
            ['time', '>=', $filter['from_date']],
            ['time', '<=', $filter['to_date']],
            ['login', '=', $login],
        ];

        $query = self::query();
        $conn = $query->getConnection()->getName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';
        $zero = $pgsql ? '0::numeric' : '0';

        $query->addSelect(DB::raw("SUM(CASE WHEN profit > 0 THEN profit ELSE {$zero} END) AS deposit"))
            ->addSelect(DB::raw("SUM(CASE WHEN profit < 0 THEN profit ELSE {$zero} END) AS withdrawal"));

        if (count($group_by_fn) > 1) {
            $parts = array_map(fn ($p) => ($pgsql ? 'EXTRACT(' . self::toPgsqlExtractUnit($p) . ' FROM time)::text' : strtoupper($p) . '(time)'), $group_by_fn);
            $query->addSelect(DB::raw('CONCAT(' . implode(", '-', ", $parts) . ') AS date'));
        } else {
            $part = strtoupper($group_by_fn[0] ?? 'YEAR');
            $extractUnit = $pgsql ? self::toPgsqlExtractUnit($part) : $part;
            $extractExpr = $pgsql ? "EXTRACT({$extractUnit} FROM time)" : "{$part}(time)";
            $query->addSelect(DB::raw("{$extractExpr} AS date"));
        }

        return $query
            ->where($where_part)
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    // traded lots by volume: (out, out by)
    public static function getTradedLotsByVolume($logins, $filter = ['from_date' => '', 'to_date' => ''], $group_by_fn = [])
    {
        if (!is_array($logins)) {
            $logins = (array) $logins;
        }

        if (empty($filter['to_date'])) {
            $filter['to_date'] = date('Y-m-d H:s:i');
        }

        $where_part = [
            ['time', '>=', $filter['from_date']],
            ['time', '<=', $filter['to_date']],
        ];

        $query = self::query();
        $conn = $query->getConnection()->getName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';

        $query->addSelect(self::mt5VolumeLotsSql('volume', 'lots'));

        if (count($group_by_fn) > 1) {
            $parts = array_map(fn ($p) => ($pgsql ? 'EXTRACT(' . self::toPgsqlExtractUnit($p) . ' FROM time)::text' : strtoupper($p) . '(time)'), $group_by_fn);
            $query->addSelect(DB::raw('CONCAT(' . implode(", '-', ", $parts) . ') AS date'));
        } elseif (!empty($group_by_fn)) {
            $part = strtoupper($group_by_fn[0]);
            $extractUnit = $pgsql ? self::toPgsqlExtractUnit($part) : $part;
            $extractExpr = $pgsql ? "EXTRACT({$extractUnit} FROM time)" : "{$part}(time)";
            $query->addSelect(DB::raw("{$extractExpr} AS date"));
        } else {
            $query->addSelect('time as date');
        }

        return $query
            ->whereIn('action', ['0', '1'])
            ->whereIn('entry', [1, 3])
            ->where($where_part)
            ->whereIn('login', $logins)
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    // most traded symbols by trade:  (out, out by)
    public static function getUserMostTraded($logins, $limit = 10)
    {
        if (!is_array($logins)) {
            $logins = (array) $logins;
        }

        return self::query()
            ->select('symbol')
            ->addSelect(self::mt5VolumeLotsSql('volume', 'total'))
            ->addSelect(DB::raw('SUM(profit) AS profit'))
            ->whereIn('login', $logins)
            ->whereIn('action', ['0', '1'])
            ->whereIn('entry', [1, 3])
            ->groupBy('symbol')
            ->orderBy('total', 'DESC')
            ->limit($limit)
            ->get();
    }

    // positions by sentiment:  (out, out by)
    public static function getPositionsBySentiment($logins)
    {
        if (!is_array($logins)) {
            $logins = (array) $logins;
        }

        return self::query()
            ->select('action as CMD')
            ->addSelect(self::mt5VolumeLotsSql('volume', 'TOTAL'))
            ->whereIn('login', $logins)
            ->whereIn('action', ['0', '1'])
            ->whereIn('entry', [1, 3])
            ->groupBy('action')
            ->get();
    }

    public static function getTotalVolumes($logins)
    {
        return self::query()
            ->addSelect(self::mt5VolumeLotsSql('volume', 'volumes'))
            ->whereIn('action', ['0', '1'])
            ->whereIn('entry', [1, 3])
            ->whereIn('login', $logins)
            ->value('volumes');
    }
}
