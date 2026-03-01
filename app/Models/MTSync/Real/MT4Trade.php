<?php

namespace App\Models\MTSync\Real;

use App\Models\Comment;
use App\Models\MtAccount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MT4Trade extends Model
{
    protected $connection = 'meta_trader_real';

    protected $table = 'mt4_trades';

    protected $primaryKey = 'ticket';

    protected $guarded = ['id'];

    protected $perPage = 50;

    public const OPENED_TRADE_DATE = '1970-01-01 00:00:00';

    public function account(): BelongsTo
    {
        return $this->belongsTo(MTRealAccount::class, 'account_id');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    public static function getScalpingTrades($filter = [], $allowedTime = 10)
    {
        $select_arr = $filter['select_arr'] ?? [];
        $where_arr = $filter['where_arr'] ?? [];
        $where_in_arr = $filter['where_in_arr'] ?? [];

        $query = self::query();
        $conn = $query->getConnection()->getName();

        if ($select_arr) {
            $query = $query->select($select_arr);
        }

        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';
        $diffExpr = $pgsql
            ? 'EXTRACT(EPOCH FROM (close_time - open_time)) / 60'
            : 'TIME_TO_SEC(TIMEDIFF(close_time, open_time)) / 60';
        $query = $query->whereRaw("{$diffExpr} <= ?", [$allowedTime]);

        if (!empty($where_arr)) {
            $query = $query->where($where_arr);
        }

        if (!empty($where_in_arr)) {
            foreach ($where_in_arr as $k => $v) {
                if (count($v) > 30000) {
                    $query = $query->where(function ($q) use ($k, $v) {
                        foreach (array_chunk($v, 30000) as $i => $chunk) {
                            $i === 0 ? $q->whereIn($k, $chunk) : $q->orWhereIn($k, $chunk);
                        }
                    });
                } else {
                    $query = $query->whereIn($k, $v);
                }
            }
        }

        return $query
//            ->with('comments')->withCount('comments') @TODO need to check
            ->get()->toArray();
    }

    public static function getScalpingTrade($filter = [])
    {
        $obj = new self();

        $select_arr = $filter['select_arr'] ?? [];
        $where_arr = $filter['where_arr'] ?? [];
        $where_in_arr = $filter['where_in_arr'] ?? [];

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
        $obj = $obj->first();
        $obj->MODEL = get_class(new self());

        $scalpingData = [
            'login' => $obj->login,
            'ticket' => $obj->ticket,
            'symbol' => $obj->symbol,
            'position_id' => $obj->ticket,
            'action' => $obj->action,
            'volume' => $obj->volume,
            'open_time' => $obj->open_time,
            'open_price' => $obj->open_price,
            'close_time' => $obj->close_time,
            'close_price' => $obj->close_price,
            'profit' => $obj->profit,
            'model' => get_class(new self()),
        ];

        return [
            'scalping_data' => $scalpingData,
            'obj' => $obj,
        ];
    }

    public static function getTransactions($filter = [])
    {
        $obj = new self();

        $select_arr = $filter['select_arr'] ?? [];
        $where_arr = array_filter($filter['where_arr']) ?? [];
        $where_in_arr = $filter['where_in_arr'] ?? [];
        $where_not_in_arr = $filter['where_not_in_arr'] ?? [];
        $where_like_arr = $filter['where_like_arr'] ?? [];
        $where_not_like_arr = $filter['where_not_like_arr'] ?? [];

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
                    $obj = $obj->where(function ($q) use ($k, $v) {
                        foreach ($v as $key => $word) {
                            $q->where($k, 'not like', '%' . $word . '%');
                        }
                    });
                }
            }
        }

        return $obj->orderBy((new MT4Trade())->primaryKey, 'desc');
    }

    public static function getMonthlyDepositAndWithdrawal($login, $filter = ['from_date' => '', 'to_date' => ''], $group_by_fn = [])
    {
        if (empty($filter['to_date'])) {
            $filter['to_date'] = date('Y-m-d H:s:i');
        }

        $where_part = [
            ['action', '=', 6],
            ['close_time', '>', self::OPENED_TRADE_DATE],
            ['close_time', '>=', $filter['from_date']],
            ['close_time', '<=', $filter['to_date']],
            ['login', '=', $login],
        ];

        $query = self::query();
        $conn = $query->getConnection()->getName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';
        $zero = $pgsql ? '0::numeric' : '0';

        $query->addSelect(DB::raw("SUM(CASE WHEN profit > 0 AND comment NOT LIKE 'agent%' AND comment NOT LIKE 'rebate%' THEN profit ELSE {$zero} END) AS deposit"))
            ->addSelect(DB::raw("SUM(CASE WHEN profit < 0 THEN profit ELSE {$zero} END) AS withdrawal"));

        if (count($group_by_fn) > 1) {
            $parts = array_map(fn ($p) => ($pgsql ? 'EXTRACT(' . strtoupper($p) . ' FROM open_time)::text' : strtoupper($p) . '(open_time)'), $group_by_fn);
            $query->addSelect(DB::raw('CONCAT(' . implode(", '-', ", $parts) . ') AS date'));
        } else {
            $part = strtoupper($group_by_fn[0] ?? 'YEAR');
            $extractExpr = $pgsql ? "EXTRACT({$part} FROM open_time)" : "{$part}(open_time)";
            $query->addSelect(DB::raw("{$extractExpr} AS date"));
        }

        return $query
            ->where($where_part)
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public static function getTradedLotsByVolume($logins, $filter = ['from_date' => '', 'to_date' => ''], $group_by_fn = [])
    {
        if (!is_array($logins)) {
            $logins = (array) $logins;
        }

        if (empty($filter['to_date'])) {
            $filter['to_date'] = date('Y-m-d H:s:i');
        }

        $where_part = [
            ['close_time', '>', self::OPENED_TRADE_DATE],
            ['close_time', '>=', $filter['from_date']],
            ['close_time', '<=', $filter['to_date']],
        ];

        $query = self::query();
        $conn = $query->getConnection()->getName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';
        $roundExpr = $pgsql ? 'ROUND((SUM(volume))::numeric, 2)' : 'ROUND(SUM(volume), 2)';

        $query->addSelect(DB::raw("{$roundExpr} AS lots"));

        if (count($group_by_fn) > 1) {
            $parts = array_map(fn ($p) => ($pgsql ? 'EXTRACT(' . strtoupper($p) . ' FROM open_time)::text' : strtoupper($p) . '(open_time)'), $group_by_fn);
            $query->addSelect(DB::raw('CONCAT(' . implode(", '-', ", $parts) . ') AS date'));
        } elseif (!empty($group_by_fn)) {
            $part = strtoupper($group_by_fn[0]);
            $extractExpr = $pgsql ? "EXTRACT({$part} FROM open_time)" : "{$part}(open_time)";
            $query->addSelect(DB::raw("{$extractExpr} AS date"));
        } else {
            $query->addSelect('open_time as date');
        }

        return $query
            ->whereIn('action', ['0', '1'])
            ->where($where_part)
            ->whereIn('login', $logins)
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public static function getUserMostTraded($logins, $limit = 10)
    {
        if (!is_array($logins)) {
            $logins = (array) $logins;
        }

        $query = self::query();
        $conn = $query->getConnection()->getName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';
        $volume = $pgsql ? 'volume::numeric' : 'volume';

        return $query
            ->select('symbol')
            ->addSelect(DB::raw("SUM({$volume}) AS total"))
            ->addSelect(DB::raw('SUM(profit) AS profit'))
            ->whereIn('login', $logins)
            ->whereIn('action', ['0', '1'])
            ->groupBy('symbol')
            ->orderBy('total', 'DESC')
            ->limit($limit)
            ->get();
    }

    public static function getCommissions($login, $filter = ['from_date' => '', 'to_date' => ''], $interval = 'monthly', $group_by_fn = [])
    {
        if (empty($filter['to_date'])) {
            $filter['to_date'] = date('Y-m-d H:s:i');
        }

        $where_part = [
            ['action', '=', 6],
            ['close_time', '>', self::OPENED_TRADE_DATE],
            ['close_time', '>=', $filter['from_date']],
            ['close_time', '<=', $filter['to_date']],
            ['login', '=', $login],
        ];

        $query = self::query();
        $conn = $query->getConnection()->getName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';
        $zero = $pgsql ? '0::numeric' : '0';

        $query->addSelect(DB::raw("SUM(CASE WHEN comment LIKE 'agent%' THEN profit ELSE {$zero} END) AS total_commission"))
            ->addSelect(DB::raw("SUM(CASE WHEN comment LIKE 'rebate%' THEN profit ELSE {$zero} END) AS total_rebates"));

        if (count($group_by_fn) > 1) {
            $parts = array_map(fn ($p) => ($pgsql ? 'EXTRACT(' . strtoupper($p) . ' FROM open_time)::text' : strtoupper($p) . '(open_time)'), $group_by_fn);
            $query->addSelect(DB::raw('CONCAT(' . implode(", '-', ", $parts) . ') AS date'));
        } else {
            $part = strtoupper($group_by_fn[0] ?? 'YEAR');
            $extractExpr = $pgsql ? "EXTRACT({$part} FROM open_time)" : "{$part}(open_time)";
            $query->addSelect(DB::raw("{$extractExpr} AS date"));
        }

        return $query
            ->where($where_part)
            ->groupBy('date')
            ->get();
    }

    public static function getPositionsBySentiment($logins)
    {
        if (!is_array($logins)) {
            $logins = (array) $logins;
        }

        $query = self::query();
        $conn = $query->getConnection()->getName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';
        $volume = $pgsql ? 'volume::numeric' : 'volume';

        return $query
            ->select('action as CMD')
            ->addSelect(DB::raw("SUM({$volume}) AS TOTAL"))
            ->whereIn('login', $logins)
            ->whereIn('action', ['0', '1'])
            ->groupBy('action')
            ->get();
    }

    public static function getAgentFirstLevelRebate($login, $request)
    {
        $obj = new self();

        $agent_rebates = [];

        // we get the data stored through metatrader
        $agent_records = $obj::select(
            'ticket as ticket',
            'login as login',
            'close_time as time',
            'profit as profit',
            'volume',
            'comment as comment',
        )->where(function ($agent) use ($login) {
            $agent->where('login', $login)->where(function ($comm) {
                $comm->where('comment', 'like', '%agent%');
            });
        })->get()
            ->keyBy(function ($t) {
                return substr($t['comment'], strpos($t['comment'], '#') + 1);
            })->toArray();

        // get user orders
        if (count($agent_records)) {
            $user_login = [];
            foreach ($agent_records as $ticket) {
                $comment = $ticket['comment'];
                preg_match("/\'\d+\'/", $comment, $ticket_logins);
                if ($ticket_logins) {
                    $user_login[] = str_replace('\'', '', $ticket_logins[0]);
                }
            }

            $user_referral_logins = array_unique($user_login);

            $user_trades = $obj::select(
                'mt4_trades.ticket as ticket',
                'mt4_trades.close_time as time',
                'mt4_trades.close_price as close_price',
                'mt4_trades.comment as comment',
                'mt4_trades.profit as profit',
                'mt4_trades.symbol as symbol',
                'mt4_trades.login as login',
                'users.agent as agent_login',
                'users.group as group',
                'volume',
            )->join('users', function ($a) {
                $a->on('users.account_id', '=', 'mt4_trades.account_id');
            });

            if ($request->has('login')) {
                $user_trades = $user_trades->where('mt4_trades.login', $request->get('login'));
            }

            if ($request->has('ticket')) {
                $user_trades = $user_trades->where('mt4_trades.ticket', $request->get('ticket'));
            }

            if ($request->has('symbol')) {
                $user_trades = $user_trades->where('mt4_trades.symbol', $request->get('symbol'));
            }

            if ($request->has('created_at_from')) {
                $user_trades = $user_trades->whereDate('mt4_trades.close_time', '>=', $request->get('created_at_from'));
            }

            if ($request->has('created_at_to')) {
                $user_trades = $user_trades->whereDate('mt4_trades.close_time', '<=', $request->get('created_at_to'));
            }

            $user_trades = $user_trades->where(function ($clients) use ($user_referral_logins) {
                $clients->whereIn('mt4_trades.login', $user_referral_logins)
                    ->where('mt4_trades.close_price', '!=', '0')
                    ->where('mt4_trades.comment', 'not like', '%adjustment%')
                    ->whereNotIn('mt4_trades.action', ['6', '7']);
            })->get()->keyBy('ticket')->toArray();

            // remap the data
            foreach ($agent_records as $ticket => $agent_data) {
                if (array_key_exists($ticket, $user_trades)) {
                    $user_data = $user_trades[$ticket];
                    $rebate_profit = $agent_data['profit'];
                    $rebate_volume = $user_data['volume'];
                    $rebate_rate = ($rebate_volume > 0 ? ($rebate_profit / $rebate_volume) : 0);

                    $agent_rebates[] = [
                        'date' => $user_data['time'],
                        'ticket' => $user_data['ticket'],
                        'login' => $user_data['login'],
                        'symbol' => $user_data['symbol'],
                        'volume' => floatval($rebate_volume),
                        'profit' => $user_data['profit'],
                        'rebate_profit' => round($rebate_profit, 4),
                        'rebate_rate' => round($rebate_rate, 4),
                        'agent_account' => $user_data['agent_login'],
                        'group' => $user_data['group'],
                    ];
                }
            }
        }

        return $agent_rebates;
    }

    public static function getAgentMultiLevelRebate($login, $request)
    {
        $obj = new self();

        $agent_rebates = [];

        // we get the data stored through agent handler
        $agent_records = $obj::select(
            'ticket as ticket',
            'login as login',
            'close_time as time',
            'profit as profit',
            'comment as comment',
            'volume',
        );
        if ($request->has('login')) {
            $agent_records = $agent_records->where('login', $request->get('login'));
        }

        if ($request->has('ticket')) {
            $agent_records = $agent_records->where('ticket', $request->get('ticket'));
        }

        if ($request->has('created_at_from')) {
            $agent_records = $agent_records->whereDate('close_time', '>=', $request->get('created_at_from'));
        }

        if ($request->has('created_at_to')) {
            $agent_records = $agent_records->whereDate('close_time', '<=', $request->get('created_at_to'));
        }

        $agent_records = $agent_records->where(function ($agent) use ($login, $request) {
            $agent->where('login', $login)->where(function ($comm) use ($request) {
                $comm->where('comment', 'like', '%rebate:%');

                if ($request->has('symbol')) {
                    $symbol = $request->get('symbol');
                    $comm->where('comment', 'like', "%$symbol:%");
                }
            });
        })->get()->toArray();

        foreach ($agent_records as $agent_data) {
            $comment = str_replace('Rebate:', '', $agent_data['comment']);
            $user_data = explode('/', $comment);

            $rebate_profit = $agent_data['profit'];
            $rebate_rate = $rebate_profit / $user_data[2];

            $agent_rebates[] = [
                'date' => $agent_data['time'],
                'ticket' => $user_data[1],
                'login' => $user_data[0],
                'symbol' => $user_data[3],
                'volume' => floatval($user_data[2]),
                'profit' => $agent_data['profit'],
                'rebate_profit' => round($rebate_profit, 4),
                'rebate_rate' => round($rebate_rate, 4),
            ];
        }

        if (count($agent_rebates)) {
            $obj2 = new MTRealAccount();

            $user_referral_logins = array_unique(array_column($agent_rebates, 'login'));

            $user_accounts = $obj2::query()->select(
                'login',
                'agent as agent_account',
                'group as group',
            )->join('users', 'account_id', '=', 'id')
                ->whereIn('login', $user_referral_logins)
                ->get()
                ->toArray();

            foreach ($agent_rebates as &$data) {
                $login = $data['login'];
                $get_arr_index = array_search($login, array_column($user_accounts, 'login'));
                $data['agent_account'] = $user_accounts[$get_arr_index]['agent_account'];
                $data['group'] = $user_accounts[$get_arr_index]['group'];
            }
        }

        return $agent_rebates;
    }

    public static function getAuthOpenPositionBySymbol($symbols)
    {
        $mt_account_ids = MtAccount::query()->whereHas('application', function ($q) {
            $q->userApplications();
        })->pluck('id');

        $query = MTRealAccount::query();
        $conn = $query->getConnection()->getName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';
        $volume = $pgsql ? 'position.volume::numeric' : 'position.volume';

        return $query
            ->whereIn('mt_account_id', $mt_account_ids)
            ->join('mt4_trades as position', 'position.account_id', '=', 'accounts.id')
            ->where('trading_platform', '=', 'mt4')
            ->where('position.close_time', '=', self::OPENED_TRADE_DATE)
            ->whereIn('position.symbol', (array) $symbols)
            ->whereIn('position.action', [0, 1, 2, 3, 4, 5])
            ->select(
                'position.login as login',
                'position.open_time as time',
                'position.symbol as symbol',
                'position.open_price as price',
                'position.profit as profit'
            )
            ->addSelect(DB::raw("{$volume} / 100 AS volume"))
            ->get();
    }

    public static function getTotalVolumes($logins)
    {
        $query = self::query();
        $conn = $query->getConnection()->getName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';
        $volume = $pgsql ? 'volume::numeric' : 'volume';

        return $query
            ->addSelect(DB::raw("SUM({$volume}) AS volumes"))
            ->whereIntegerInRaw('login', $logins)
            ->whereIn('action', ['0', '1'])
            ->value('volumes');
    }
}
