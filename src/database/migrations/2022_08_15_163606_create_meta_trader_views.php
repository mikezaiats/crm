<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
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
        $mt4_db_name = env('DB_REAL_MT4_DATABASE');

        DB::statement("CREATE VIEW mt5_wallet_report AS
            SELECT
                mt5_accounts.Login AS login,
                ingot_users.email AS user_email,
                classifications.display_name AS classification_name,
                currencies.code AS currency_code,
                mt5_accounts.Balance AS mt_balance,
                concat(ingot_users.first_name , ' ' , ingot_users.last_name) AS user_name,
                SUM(CASE WHEN (deals.profit > 0) THEN (deals.profit) ELSE 0 END) AS deposits,
                SUM(CASE WHEN (deals.profit < 0) THEN (deals.profit) ELSE 0 END) AS withdrawals,
                countries.name AS country_name,
                CONCAT(acquisition.first_name , ' ' , acquisition.last_name) AS acquisition_name,
                CONCAT(retention.first_name , ' ' , retention.last_name) AS retention_name ,
                referrals.name AS referral,
                apps.created_at AS application_created_at,
                CASE WHEN (app_relations.parent_app_id = app_relations.closer_app_id) THEN 'YES' ELSE 'NO' END AS cold_calls,
                MIN(case when deals.profit > 0 then (deals.TIME) end ) as first_deposit_date ,
                Sum(case when deals.time = (SELECT MIN(Time) FROM {$mt5_db_name}.mt5_deals WHERE mt5_deals.login = accounts.login GROUP BY Login) THEN deals.profit END ) as first_deposit_amount,
                MAX(case when deals.profit > 0 then (deals.TIME) end ) as last_deposit_date,
                apps.id AS app_id,
                mt_groups.currency_id AS currency_id,
                mt_groups.id AS group_id,
                mt_groups.mt_group_spec_id AS mt_group_spec_id,
                app_relations.closer_app_id AS acquisition_id,
                app_relations.follower_app_id AS retention_id,
                countries.id AS country_id,
                classifications.id AS classifications_id,
                apps.affiliate_website_id AS application_affiliate_website_id,
                accounts.created_at AS mt_account_created_at,
                accounts.id AS account_id
            FROM
                {$mt5_db_name}.mt5_accounts AS mt5_accounts
            JOIN {$ingot_db_name}.mt_accounts accounts
                ON accounts.login = mt5_accounts.Login
            JOIN {$ingot_db_name}.mt_groups mt_groups
                ON mt_groups.id = accounts.mt_group_id
            JOIN {$ingot_db_name}.currencies currencies
                ON currencies.id = mt_groups.currency_id
            JOIN {$ingot_db_name}.trading_platforms platform
                ON platform.id = mt_groups.trading_platform_id
            JOIN {$ingot_db_name}.applications apps
                ON apps.id = accounts.application_id
            LEFT JOIN {$ingot_db_name}.referrals referrals
                ON referrals.id = apps.referral_id
            JOIN {$ingot_db_name}.users ingot_users
                ON apps.id = ingot_users.application_id
            LEFT JOIN {$ingot_db_name}.countries countries
                ON countries.id = ingot_users.country_id
            LEFT JOIN {$ingot_db_name}.app_relations
                ON apps.id = app_relations.child_app_id
            LEFT JOIN {$ingot_db_name}.users retention
                ON retention.application_id = app_relations.follower_app_id
            LEFT JOIN {$ingot_db_name}.users acquisition
                ON acquisition.application_id = app_relations.closer_app_id
            LEFT JOIN {$ingot_db_name}.app_classifications app_classifications
                ON app_classifications.application_id = apps.id
            LEFT JOIN {$ingot_db_name}.classification_options classifications
                ON classifications.id = app_classifications.classification_option_id
            JOIN {$mt5_db_name}.mt5_deals deals
                ON deals.Login = mt5_accounts.Login
            WHERE
                accounts.deleted_at IS NULL
                AND apps.deleted_at IS NULL
                AND platform.name = 'mt5'
                AND mt_groups.account_type = 'wallet'
            GROUP BY
                `login`, `user_email`, `classification_name`,
                `currency_code`, `mt_balance`, `country_name`, `referral`,
                `application_created_at`, `user_name`, `acquisition_name`, `retention_name`,
                `app_relations`.`parent_app_id`, `app_relations`.`closer_app_id`, `app_id`, `currency_id` ,
                `group_id`, `retention_id`, `country_id` , `classifications_id`,
                `application_affiliate_website_id`, `mt_account_created_at`, `mt_group_spec_id`, `account_id`
         ");

        DB::statement("CREATE VIEW mt4_wallet_report AS
            SELECT
                accounts.login AS login,
                CONCAT(ingot_users.first_name, ' ' , ingot_users.last_name) as user_name,
                ingot_users.email AS user_email,
                classifications.display_name as classification_name,
                currencies.code as currency_code,
                mt4_users.BALANCE as mt_balance,
                SUM(CASE WHEN(mt4_trades.PROFIT > 0) THEN (mt4_trades.PROFIT) ELSE 0 END) AS deposits,
                SUM(CASE WHEN(mt4_trades.PROFIT < 0) THEN (mt4_trades.PROFIT) ELSE 0 END) AS withdrawals,
                countries.name AS country_name,
                Sum(case when mt4_trades.OPEN_TIME = (SELECT MIN(OPEN_TIME) FROM {$mt4_db_name}.MT4_TRADES WHERE mt4_trades.login = mt4_users.login) THEN mt4_trades.profit END ) as first_deposit_amount,
                MIN(CASE WHEN mt4_trades.PROFIT > 0 THEN mt4_trades.OPEN_TIME END) AS first_deposit_date,
                MAX(CASE WHEN mt4_trades.PROFIT > 0 THEN mt4_trades.OPEN_TIME END) AS last_deposit_date,
                CONCAT(retention.first_name, ' ', retention.last_name) AS retention_name,
                CONCAT(acquisition.first_name, ' ', acquisition.last_name) AS acquisition_name,
                referrals.name AS referral,
                CASE WHEN (app_relations.parent_app_id = app_relations.closer_app_id) THEN 'YES' ELSE 'NO'
                END AS cold_calls,
                apps.created_at AS application_created_at,
                apps.id AS app_id,
                mt_groups.currency_id AS currency_id,
                mt_groups.id AS group_id,
                mt_groups.mt_group_spec_id AS mt_group_spec_id,
                app_relations.closer_app_id AS acquisition_id,
                app_relations.follower_app_id AS retention_id,
                countries.id AS country_id,
                classifications.id AS classifications_id,
                apps.affiliate_website_id AS application_affiliate_website_id,
                accounts.created_at AS mt_account_created_at,
                accounts.id AS account_id

            FROM
                {$mt4_db_name}.MT4_USERS AS mt4_users
            JOIN {$ingot_db_name}.mt_accounts AS accounts ON
                accounts.login = mt4_users.LOGIN
            JOIN {$ingot_db_name}.mt_groups AS mt_groups ON
                accounts.mt_group_id = mt_groups.id
            JOIN {$ingot_db_name}.applications AS apps ON
                apps.id = accounts.application_id
            LEFT JOIN {$ingot_db_name}.referrals AS referrals ON
                referrals.id = apps.referral_id
            LEFT JOIN {$ingot_db_name}.users AS ingot_users ON
                ingot_users.application_id = apps.id
            LEFT JOIN {$ingot_db_name}.app_relations ON
                apps.id = app_relations.child_app_id
            LEFT JOIN {$ingot_db_name}.users as retention ON
                retention.application_id = app_relations.follower_app_id
            LEFT JOIN {$ingot_db_name}.users as acquisition ON
                acquisition.application_id = app_relations.closer_app_id
            LEFT JOIN {$ingot_db_name}.users as parent ON
                parent.application_id = app_relations.parent_app_id
            LEFT JOIN {$ingot_db_name}.countries countries ON
                countries.id = ingot_users.country_id
            LEFT JOIN {$ingot_db_name}.app_classifications AS app_classifications ON
                app_classifications.application_id = apps.id
            LEFT JOIN {$ingot_db_name}.classification_options classifications ON
                classifications.id = app_classifications.classification_option_id
            JOIN {$ingot_db_name}.currencies currencies ON
                currencies.id = mt_groups.currency_id
            JOIN {$ingot_db_name}.trading_platforms platform ON
                platform.id = mt_groups.trading_platform_id
            JOIN {$mt4_db_name}.MT4_TRADES as mt4_trades ON
                mt4_trades.LOGIN = mt4_users.LOGIN
            WHERE
                accounts.deleted_at IS NULL
                AND apps.deleted_at IS NULL
                AND platform.name = 'mt4'
                AND mt_groups.account_type = 'wallet'
            GROUP BY
               `login`, `user_email`, `classification_name`, `currency_code`, `mt_balance`,
               `country_name`, `referral`, `application_created_at`, `user_name`,
               `acquisition_name`, `retention_name`, `app_relations`.`parent_app_id`,
               `app_relations`.`closer_app_id`, `app_id`, `currency_id`, `group_id`,
               `retention_id`, `country_id` ,  `classifications_id`,
               `application_affiliate_website_id`, `mt_account_created_at`, `mt_group_spec_id`, `account_id`
          ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mt5_wallet_report');
        Schema::dropIfExists('mt4_wallet_report');
    }
};
