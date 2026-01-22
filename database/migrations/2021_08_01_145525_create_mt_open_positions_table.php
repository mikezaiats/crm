<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateMtOpenPositionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            CREATE OR REPLACE VIEW mt_open_positions AS

            SELECT
                `mt_accounts`.`application_id` AS `application_id`,
                'mt4' AS `platform`,
                `mt4_deals`.`LOGIN` AS `login`,
                `mt4_deals`.`TICKET` AS `ticket`,
                `mt4_deals`.`SYMBOL` AS `symbol`,
                `mt4_deals`.`CMD` AS `action`,
                `mt4_deals`.`REASON` AS `reason`,
                `mt4_deals`.`VOLUME` / 100 AS `volume`,
                `mt4_deals`.`OPEN_TIME` AS `time`,
                `mt4_deals`.`OPEN_PRICE` AS `price`,
                `mt4_deals`.`PROFIT` AS `profit`
            FROM
                `mt4_real`.`MT4_TRADES` as `mt4_deals`
            RIGHT JOIN
            `mt_accounts`ON `mt4_deals`.`login` = `mt_accounts`.`login`
            RIGHT JOIN
            `mt_groups` ON `mt_accounts`.`mt_group_id` = `mt_groups`.`id` and `mt_groups`.`trading_platform_id` = 1
            WHERE
                `mt4_deals`.`CLOSE_TIME` = '1970-01-01 00:00:00' AND `mt4_deals`.`CMD` IN (0 , 1, 2, 3, 4, 5)

            UNION ALL

            SELECT
                `mt_accounts`.`application_id` AS `application_id`,
                'mt5' AS `platform`,
                `mt5_positions`.`Login` AS `login`,
                `mt5_positions`.`Position` AS `ticket`,
                `mt5_positions`.`Symbol` AS `symbol`,
                `mt5_positions`.`Action` AS `action`,
                `mt5_positions`.`Reason` AS `reason`,
                `mt5_positions`.`Volume` / 10000 AS `volume`,
                `mt5_positions`.`TimeCreate` AS `time`,
                `mt5_positions`.`PriceOpen` AS `price`,
                `mt5_positions`.`Profit` AS `profit`
            FROM
                `mt5`.`mt5_positions` as `mt5_positions`
            RIGHT JOIN
                `mt_accounts` ON `mt5_positions`.`login` = `mt_accounts`.`login`
            RIGHT JOIN
                `mt_groups` ON `mt_accounts`.`mt_group_id` = `mt_groups`.`id` and `mt_groups`.`trading_platform_id` = 2
            WHERE `Action` IN (0,1);
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mt_open_positions');
    }
}
