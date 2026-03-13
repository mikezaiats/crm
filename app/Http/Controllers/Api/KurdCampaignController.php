<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MtAccount;
use App\Models\MTSync\Real\MT5Deal;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KurdCampaignController extends Controller
{
    public function getData(Request $request)
    {
        $type = $request->query('type', 'daily');

        $targetedLots = $request->query('lots', 10);

        $mtAllocations = ['FSA Kurdistan Welcoming Bonus', 'FSA Kurdistan'];

        // Fetch mtAccounts efficiently with fewer queries
        $mtAccounts = MtAccount::query()->activeAccount()
            ->whereHas('mtGroup.mtGroupAllocation', function ($query) use ($mtAllocations) {
                $query->whereIn('name', $mtAllocations);
            })
            ->whereHas('mtGroup.tradingPlatform', function ($query) {
                $query->where('name', 'mt5');
            })
            ->pluck('login')
            ->toArray();

        if (empty($mtAccounts)) {
            return response()->json([]);
        }

        $dateRange = match ($type) {
            'weekly' => [now()->startOfWeek(Carbon::SATURDAY), now()->endOfWeek(Carbon::SATURDAY), 50],
            default => [now()->startOfDay(), now()->endOfDay(), $targetedLots]
        };

        [$startDate, $endDate, $targetedLots] = $dateRange;

        // Fetch accounts with at least targeted lots efficiently
        $conn = (new MT5Deal())->getConnectionName();
        $pgsql = config("database.connections.{$conn}.driver") === 'pgsql';
        $volExpr = $pgsql ? 'volume::numeric / sl_size::numeric' : 'volume / sl_size';

        $accounts = MT5Deal::query()
            ->selectRaw("login, ROUND(SUM({$volExpr}), 4) as total_standard_lots")
            ->fromSub(function ($query) use ($startDate, $endDate) {
                $query->select('mt5_deals.id', 'mt5_deals.login', 'mt5_deals.volume', 'mt5_symbols.sl_size')
                    ->from('mt5_deals')
                    ->join('mt5_symbols', 'mt5_symbols.symbol', '=', 'mt5_deals.symbol')
                    ->whereBetween('mt5_deals.time', [$startDate, $endDate])
                    ->whereIn('mt5_deals.action', [0, 1]) // Buy and Sell
                    ->whereIn('mt5_deals.entry', [1, 3]) // Out and Out By
                    ->distinct();
            }, 'unique_deals')
            ->groupBy('login')
            ->havingRaw('total_standard_lots >= ?', [$targetedLots])
            ->get();

        $accounts = $accounts->whereIn('login', $mtAccounts)->values();

        return response()->json($accounts);
    }
}
