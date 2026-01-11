<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetaTrader4Enum;
use App\Http\Controllers\Controller;
use App\Models\Instrument;
use App\Models\MtAccount;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Position;
use App\Models\TradingPlatform;
use Illuminate\Http\Request;

class IndexDividendReportController extends Controller
{
    public function index(Request $request)
    {
        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $instruments = Instrument::query()->pluck('symbol', 'id')->toArray();

        $trading_platform = $request->get('trading_platform');

        $trades = [];

        if ($request->has('trading_platform')) {
            $instruments_filter = Instrument::query()->whereHas('corporateEvent', function ($f) use ($request) {
                if ($request->has('instrument')) {
                    $f->where('instrument_id', $request->get('instrument'));
                }

                if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
                    $f->whereDate('distribution_date', '>=', $request->get('from_date'));
                }

                if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
                    $f->whereDate('distribution_date', '<=', $request->get('to_date'));
                } else {
                    $f->whereBetween('distribution_date', [now(), now()->addDays(7)]);
                }
            })->pluck('symbol')->toArray();

            $mt_accounts = MtAccount::query()->whereHas('application', function ($a) {
                $a->userApplications();
            })->whereHas('mtGroup', function ($q) {
                $q->whereIn('account_type', ['real']);
            })->whereHas('mtGroup', function ($g) use ($trading_platform) {
                $g->where('trading_platform_id', $trading_platform);
            })->pluck('login')->toArray();

            if ($trading_platform == '1') {
                $trades = MT4Trade::query()
                    ->whereIntegerInRaw('login', $mt_accounts)
                    ->whereIn('symbol', $instruments_filter)
                    ->where('close_time', '>', MetaTrader4Enum::OPENED_TRADE_DATE)
                    ->when($request->has('user_name'), function ($query) use ($request) {
                        $query->whereHas('account.mtUser', function ($query) use ($request) {
                            $query->where('first_name', 'like', '%' . $request->get('user_name') . '%');
                            $query->orWhere('last_name', 'like', '%' . $request->get('user_name') . '%');
                        });
                    })->with('account.mtUser');
            } else {
                $trades = MT5Position::query()
                    ->whereIntegerInRaw('login', $mt_accounts)
                    ->whereIn('symbol', $instruments_filter)
                    ->when($request->has('user_name'), function ($query) use ($request) {
                        $query->whereHas('account.mtUser', function ($query) use ($request) {
                            $query->where('first_name', 'like', '%' . $request->get('user_name') . '%');
                            $query->orWhere('last_name', 'like', '%' . $request->get('user_name') . '%');
                        });
                    })->with('account.mtUser');
            }

            $trades = $trades->paginate();
        }

        return view('templates.crm.admin.corporate_events_reports.index', compact('request', 'trading_platforms', 'trades', 'instruments'));
    }
}
