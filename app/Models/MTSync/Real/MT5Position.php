<?php

namespace App\Models\MTSync\Real;

use App\Models\MtAccount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MT5Position extends Model
{
    protected $connection = 'meta_trader_real';

    protected $table = 'mt5_positions';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $primaryKey = 'position_id';

    protected $casts = [
        'time_created' => 'datetime',
        'time_updated' => 'datetime',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(MTRealAccount::class, 'account_id');
    }

    public static function getPositions($filter = [])
    {
        $select_arr = $filter['select_arr'] ?? [];
        $where_arr = $filter['where_arr'] ?? [];
        $where_in_arr = $filter['where_in_arr'] ?? [];
        $where_not_in_arr = $filter['where_not_in_arr'] ?? [];
        $where_like_arr = $filter['where_like_arr'] ?? [];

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

        return $obj->orderBy((new MT5Position())->primaryKey, 'desc');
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
            ->join('mt5_positions as position', 'position.account_id', '=', 'accounts.id')
            ->where('trading_platform', 'mt5')
            ->whereIn('position.symbol', (array) $symbols)
            ->whereIn('position.action', [0, 1])
            ->select(
                'position.login as login',
                'position.time_created as time',
                'position.open_price as price',
                'position.symbol as symbol',
                'position.profit as profit'
            )
            ->addSelect(DB::raw("{$volume} / 10000 AS volume"))
            ->get();
    }
}
