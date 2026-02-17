<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\MetaTrader\MetaTrader5;
use Throwable;

class MtPricesController extends Controller
{
    public function index()
    {
        $symbols = [];

        try {
            $metatrader = new MetaTrader5();

            $array_symbol = implode(',', [
                'USDVND', 'USDKES', 'USDTZS', 'USDNGN', 'USDPKR', 'USDCAD', 'USDTHB', 'USDMYR',
                'USDIDR', 'USDJOD', 'USDIQD', 'USDEGP', 'USDTUSD', 'USDEGP.B', 'USDJOD.B', 'USDBDT',
                'EURAUD', 'EURGBP', 'EUREGP', 'EURUSD', 'EURTHB',
                'AUDUSD', 'AUDTHB', 'AUDEGP',
                'GBPEGP', 'GBPAUD', 'GBPUSD',
                'BTCUSD', 'ETHUSD',
                'USDKWD', 'EURKWD', 'AUDKWD', 'GBPKWD',
            ]);

            $pair_details = $metatrader->getTickPrice($array_symbol);
            $pair_details = json_decode((string) $pair_details, true);
            if (array_key_exists('status', $pair_details) && $pair_details['status'] == 'success') {
                $symbols = $pair_details['data'];
            }
        } catch (Throwable $e) {
            report_error(['table_name' => 'mt_prices'], $e);
        }

        return view('templates.crm.admin.symbol_prices.index', compact('symbols'));
    }
}
