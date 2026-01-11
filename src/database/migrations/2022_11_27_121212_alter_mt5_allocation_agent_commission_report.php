<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $ingot_db_name = env('DB_DATABASE');
        $mt5_db_name = env('DB_MT5_DATABASE');

        DB::statement("CREATE OR REPLACE VIEW mt5_allocation_agent_commission_report AS
            SELECT
                `mt_groups`.`id` as mt_group_id,
                `mt_accounts`.`id` as mt_account_id,
                `mt_accounts`.`application_id` as `agent_application_id`,
                `mt_accounts`.`login` as `agent_login`,
                `currencies`.`code` as `currency_code`,
                `mt_groups`.`number` as mt_group_number,
                `mt_groups`.`display_name` as mt_group_name,
                `allocations`.`id` as allocation_id,
                `allocations`.`name` as allocation_name,
                `mt_groups`.`trading_platform_id` as `trading_platform_id`,
                CASE WHEN `mt_groups`.`trading_platform_id` = 2 THEN 'mt5' END As platform,
                Date(`deals`.`Time`) as `time`,
                SUM(CASE WHEN `deals`.`Action` = 2 and deals.Profit > 0 AND Comment NOT LIKE 'agent%' AND Comment NOT LIKE 'rebate%' THEN deals.Profit ELSE 0 END) AS deposit,
                SUM(CASE WHEN `deals`.`Action` = 2 and deals.Profit < 0 THEN deals.Profit ELSE 0 END) AS withdrawal ,
                SUM(CASE WHEN `deals`.`Action` = 2 and Comment LIKE 'agent%' THEN deals.Profit ELSE 0 END) AS commission,
                SUM(CASE WHEN `deals`.`Action` = 3 THEN deals.Profit ELSE 0 END) As credit

            from
                {$mt5_db_name}.mt5_accounts as mt5_accounts
                join {$mt5_db_name}.mt5_deals as deals on mt5_accounts.Login = deals.Login and action in (2, 3)
                join mt_accounts as mt_accounts on mt_accounts.login = mt5_accounts.Login and mt_accounts.deleted_at is null
                join mt_groups as mt_groups on mt_groups.mt_account_id = mt_accounts.id and mt_groups.trading_platform_id = 2 and mt_groups.deleted_at is null
                join mt_group_allocations as allocations on mt_groups.mt_group_allocation_id = allocations.id and allocations.deleted_at is null
                join currencies as currencies on mt_groups.currency_id = currencies.id and currencies.deleted_at is null

            WHERE
                mt5_accounts.Login IN (
                    select login from mt_accounts
                    join mt_groups on mt_account_id = mt_accounts.id
                    and mt_groups.trading_platform_id = 2
                    and mt_groups.account_type in ('agent' , 'real')
                    and mt_groups.deleted_at is null
                    and mt_accounts.deleted_at is null
                )

            GROUP BY
                `mt_groups`.`id`,
                `time`
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $ingot_db_name = env('DB_DATABASE');
        $mt5_db_name = env('DB_MT5_DATABASE');

        DB::statement("CREATE OR REPLACE VIEW mt5_allocation_agent_commission_report AS
            SELECT
                `mt5_accounts`.`Login` as `login` ,
                `mt_groups`.`id` as mt_group_id,
                `mt_accounts`.`id` as mt_account_id,
                `mt_accounts`.`application_id` as `agent_application_id`,
                `mt_accounts`.`login` as `agent_login`,
                `currencies`.`code` as `currency_code`,
                `mt_groups`.`number` as mt_group_number,
                `mt_groups`.`display_name` as mt_group_name,
                `allocations`.`id` as allocation_id,
                `allocations`.`name` as allocation_name,
                `trading_platform_id` as `trading_platform_id`,
                CASE WHEN trading_platform_id = 2 THEN 'mt5' END As platform,
                Date(`deals`.`Time`) as `time`,
                SUM(CASE WHEN `deals`.`Action` = 2 and deals.Profit > 0 AND Comment NOT LIKE 'agent%' AND Comment NOT LIKE 'rebate%' THEN deals.Profit ELSE 0 END) AS deposit,
                SUM(CASE WHEN `deals`.`Action` = 2 and deals.Profit < 0 THEN deals.Profit ELSE 0 END) AS withdrawal ,
                SUM(CASE WHEN `deals`.`Action` = 2 and Comment LIKE 'agent%' THEN deals.Profit ELSE 0 END) AS commission,
                SUM(CASE WHEN `deals`.`Action` = 3 THEN deals.Profit ELSE 0 END) As credit

            from
                {$mt5_db_name}.mt5_accounts as mt5_accounts
                left join {$mt5_db_name}.mt5_deals as deals on mt5_accounts.Login = deals.Login and action in (2, 3)
                left join mt_accounts as mt_accounts on mt_accounts.login = mt5_accounts.Login and mt_accounts.deleted_at is null
                left join mt_groups as mt_groups on mt_groups.mt_account_id = mt_accounts.id and mt_groups.trading_platform_id = 2 and mt_groups.deleted_at is null
                left join mt_group_allocations as allocations on mt_groups.mt_group_allocation_id = allocations.id and allocations.deleted_at is null
                left join currencies as currencies on mt_groups.currency_id = currencies.id and currencies.deleted_at is null

            WHERE
                mt5_accounts.Login IN (
                    select login from mt_accounts
                    join mt_groups on mt_account_id = mt_accounts.id
                    and mt_groups.trading_platform_id = 2
                    and mt_groups.account_type in ('agent' , 'real')
                    and mt_groups.deleted_at is null
                    and mt_accounts.deleted_at is null
                )

            GROUP BY
                `login`,
                `time`,
                `mt_groups`.`id`,
                `mt_accounts`.`id`,
                `mt_accounts`.`application_id`,
                `currencies`.`code`,
                `mt_groups`.`number`,
                `mt_groups`.`display_name`,
                `allocations`.`id`,
                `allocations`.`name`,
                `trading_platform_id`
        ");
    }
};
