<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateViewMtClosedPositions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            CREATE OR REPLACE VIEW mt_closed_positions AS

            SELECT
                `mt_accounts`.`application_id` AS `application_id`,
                'mt4' AS `platform`,
                `mt4_deals`.`LOGIN` AS `login`,
                `mt4_deals`.`TICKET` AS `ticket`,
                `mt4_deals`.`SYMBOL` AS `symbol`,
                `mt4_deals`.`CMD` AS `action`,
                `mt4_deals`.`REASON` AS `reason`,
                `mt4_deals`.`VOLUME` / 100 AS `volume`,
                `mt4_deals`.`CLOSE_TIME` AS `time`,
                `mt4_deals`.`CLOSE_PRICE` AS `price`,
                `mt4_deals`.`PROFIT` AS `profit`
            FROM
                `mt4_real`.`MT4_TRADES` as `mt4_deals`
            RIGHT JOIN
            `mt_accounts`ON `mt4_deals`.`login` = `mt_accounts`.`login`
            RIGHT JOIN
            `mt_groups` ON `mt_accounts`.`mt_group_id` = `mt_groups`.`id` and `mt_groups`.`trading_platform_id` = 1
            WHERE
                `mt4_deals`.`CLOSE_TIME` > '1970-01-01 00:00:00' AND `mt4_deals`.`CMD` IN (0 , 1, 2, 3, 4, 5)

            UNION ALL

            SELECT
                `mt_accounts`.`application_id` AS `application_id`,
                'mt5' AS `platform`,
                `mt5_deals`.`Login` AS `login`,
                `mt5_deals`.`PositionID` AS `ticket`,
                `mt5_deals`.`Symbol` AS `symbol`,
                `mt5_deals`.`Action` AS `action`,
                `mt5_deals`.`Reason` AS `reason`,
                `mt5_deals`.`VolumeClosed` / 10000 AS `volume`,
                `mt5_deals`.`Time` AS `time`,
                `mt5_deals`.`Price` AS `price`,
                `mt5_deals`.`Profit` AS `profit`
            FROM
                `mt5`.`mt5_deals` as `mt5_deals`
            RIGHT JOIN
                `mt_accounts` ON `mt5_deals`.`login` = `mt_accounts`.`login`
            RIGHT JOIN
                `mt_groups` ON `mt_accounts`.`mt_group_id` = `mt_groups`.`id` and `mt_groups`.`trading_platform_id` = 2
            WHERE `VolumeClosed` <> '0' and `Action` IN (0,1);
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('DROP VIEW IF EXISTS `mt_closed_positions`');
    }
}
