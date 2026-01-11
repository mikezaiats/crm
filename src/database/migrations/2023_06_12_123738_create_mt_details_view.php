<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('
            CREATE VIEW mt_details AS
                select
                    "mt5" as trading_platform,
                    deals.Login as login,
                    SUM(deals.Profit) as total_profit,
                    SUM(deals.Volume/10000) as total_volumes,
                    Max(deals.Time) as last_trade_at,
                    (select md.Symbol from mt5.mt5_deals md where md.Login = deals.Login and md.Symbol  != ""  group by Symbol order by sum(Volume) desc limit 1) as most_traded_instrument,
                    (SELECT sum(d.Volume)/10000  AS num_symbols FROM mt5.mt5_deals d where d.login = deals.Login and d.Symbol != "" GROUP BY d.Symbol ORDER BY num_symbols DESC limit 1) as most_traded_instrument_count
                from
                    mt5.mt5_deals deals
                group by
                    deals.Login

                UNION

                select
                    "mt4" as trading_platform ,
                    trades.LOGIN as login,
                    SUM(trades.PROFIT) as total_profit,
                    SUM(trades.VOLUME / 100) as total_volumes,
                    Max(trades.OPEN_TIME) as last_trade_at,
                    (select t.SYMBOL from mt4_real.MT4_TRADES t where t.LOGIN = trades.LOGIN and t.SYMBOL != "" group by t.SYMBOL order by sum(t.VOLUME)/100 DESC limit 1) as most_traded_instrument,
                    (SELECT sum(td.VOLUME)/100  AS num_symbols FROM mt4_real.MT4_TRADES td where td.LOGIN = trades.LOGIN and td.SYMBOL != "" GROUP BY td.SYMBOL ORDER BY num_symbols DESC limit 1) as most_traded_instrument_count
                from
                    mt4_real.MT4_TRADES trades

                group by
                    trades.LOGIN
            ');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mt_details_view');
    }
};
