<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\TradingPlatform;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GroupAnalyticController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;
        $dataLimit = 6;

        $topCountriesObjs = [];
        $mtAccountIds = [];
        $margin = $margin_free = $equity = $balance = $credit = $margin_level = $expert_profit = $num_accounts = 0;

        $tradingPlatformsArr = TradingPlatform::query()->pluck('name', 'id')->toArray();
        $mtGroupsArr = MtGroup::query()->where('account_type', 'real')->pluck('name', 'id')->toArray();

        $mtAccounts = MtAccount::query();

        $from_date_selected = $request->get('from_date');
        $startDate = $from_date_selected ? $from_date_selected.' 00:00:00' : '1970-01-01 00:00:00';

        $to_date_selected = $request->get('to_date');
        $endDate = $to_date_selected ?? date('Y-m-d').' 23:59:59';

        $mt_accounts_selected = $request->get('mt_accounts');
        if (!empty($mt_accounts_selected)) {
            $mt_accounts_selected = array_map('trim', explode(',', $mt_accounts_selected));
            $mtAccounts->whereIn('login', $mt_accounts_selected);
        }

        $group_selected = $request->get('group');
        if ($group_selected) {
            $mtAccounts->whereHas('mtGroup', function ($g) use ($group_selected) {
                $g->whereIn('id', $group_selected);
            });
        }

        if ($group_selected || $mt_accounts_selected) {
            $mtAccounts = $mtAccounts->whereHas('mtGroup', function ($g) {
                $g->where('account_type', 'real');
            })->whereHas('application', function ($a) {
                $a->userApplications();
            })->with(['mtGroup.tradingPlatform', 'metaTraderRealAccount'])
                ->get();

            $mtAccountIds = $mtAccounts->pluck('id')->toArray();
            $num_accounts = count($mtAccounts);

            if ($num_accounts > 0) {
                foreach ($mtAccounts as $mtAccount) {
                    $equity += $mtAccount->metaTraderRealAccount->equity;
                    $margin += $mtAccount->metaTraderRealAccount->margin;
                    $margin_free += $mtAccount->metaTraderRealAccount->free_margin;
                    $balance += $mtAccount->metaTraderRealAccount->balance;
                    $credit += $mtAccount->metaTraderRealAccount->credit;
                }

                if ($margin > 0) {
                    $margin_level = ($equity / $margin) * 100;
                }

                if ($mtAccount->isMt5()) {
                    $expert_profit += $mtAccount->metaTraderRealAccount?->mt5ProfitExpert ?? 0;
                } else {
                    $expert_profit += $mtAccount->metaTraderRealAccount?->mt4ProfitExpert ?? 0;
                }

                // get top 10 reg. countries
                $topCountriesObjs = User::query()->whereHas('application', function ($a) use ($mtAccountIds, $startDate, $endDate) {
                    $a->whereHas('mtAccount', function ($m) use ($mtAccountIds, $startDate, $endDate) {
                        $m->whereIn('id', $mtAccountIds)->whereBetween('created_at', [$startDate, $endDate]);
                    });
                })->join('countries', 'users.country_id', '=', 'countries.id')
                    ->select(DB::raw('count(*) as country_count, countries.name as country_name'))
                    ->groupBy('country_id')
                    ->orderBy('country_count', 'desc')
                    ->take($dataLimit)
                    ->get();
            }
        }

        return view('templates.crm.admin.chart_analytic.groups', compact(
            'tradingPlatformsArr',
            'mtGroupsArr',
            'request',
            'num_accounts',
            'equity',
            'margin',
            'margin_free',
            'margin_level',
            'balance',
            'credit',
            'expert_profit',
            'topCountriesObjs',
            'mtAccountIds'
        ));
    }
}
