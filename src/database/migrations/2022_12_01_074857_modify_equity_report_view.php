<?php

use Illuminate\Database\Migrations\Migration;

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

        DB::statement('DROP VIEW IF EXISTS mt4_equity_report');
        DB::statement('DROP VIEW IF EXISTS mt5_equity_report');

        DB::statement("CREATE VIEW mt4_equity_report AS
        select CONCAT(`ingot_users`.`first_name`,' ',`ingot_users`.`last_name`) as `user_name`,
            `ingot_users`.`city` as `city`,
            `company`.`company_name` as `company_name`,
            `apps`.`id` as `app_id`,
            `accounts`.`login` as `login`,
            `options`.`display_name` as `client_type`,
            `platform`.`name` as `platform`,
            `wallet_currency`.`code` as `wallet_currency`,
            ROUND(`app_wallet`.`balance`, 2) as `wallet_balance`,
           	`mt_currency`.`code` as `mt_currency`,
            ROUND(`mt_users`.`MARGIN`, 2) as `margin`,
            ROUND(`mt_users`.`MARGIN_FREE`, 2) as `free_margin`,
            ROUND(`mt_users`.`EQUITY`, 2) as `equity`,
            ROUND(`mt_users`.`CREDIT`, 2) as `credit`,
            ROUND(`mt_users`.`BALANCE`, 2) as `mt_balance`,
           `accounts`.`created_at` as `account_created_at`,
            `country`.`id` as `country_id`,
            `groups`.`id` as `mt_group_id`,
            MAX(`watch_lists`.`id`) as `watch_list_id`,
            `options`.`id` as `client_type_id`,
            `entity`.`id` as `entity_id`,
            `platform`.`id` as `platform_id`,
            `allocations`.`id` as `mt_group_allocation_id`,
            `allocations`.`name` as `allocation_name`,
            `entity`.`name` as `entity_name`,
            `application_payment_gateways`.`payment_gateways` as `app_payment_gateways`

            from {$ingot_db_name}.`mt_accounts` as `accounts`
            JOIN {$ingot_db_name}.`mt_groups` as `groups` ON `groups`.`id` = `accounts`.`mt_group_id`
            JOIN {$ingot_db_name}.`applications` as `apps` ON `accounts`.`application_id` = `apps`.`id`
            JOIN {$mt4_db_name}.`MT4_USERS` as `mt_users` ON `accounts`.`login` = `mt_users`.`LOGIN`
            LEFT JOIN {$ingot_db_name}.`users` as `ingot_users` ON `ingot_users`.`application_id` = `apps`.`id`
            LEFT JOIN {$ingot_db_name}.`app_relations` ON `apps`.`id` = `app_relations`.`child_app_id`
            LEFT JOIN {$ingot_db_name}.`users` as `retention` ON `retention`.`application_id` = `app_relations`.`follower_app_id`
            LEFT JOIN {$ingot_db_name}.`users` as `acquisition` ON `acquisition`.`application_id` = `app_relations`.`closer_app_id`
            LEFT JOIN {$ingot_db_name}.`users` as `parent` ON `parent`.`application_id` = `app_relations`.`parent_app_id`
            LEFT JOIN {$ingot_db_name}.`affiliate_websites` as `affiliate_websites` ON `apps`.`affiliate_website_id` = `affiliate_websites`.`id`
            LEFT JOIN {$ingot_db_name}.`regulation_entities` as `entity` ON `affiliate_websites`.`regulation_entity_id` = `entity`.`id`
            LEFT JOIN {$ingot_db_name}.`mt_group_allocations` as `allocations` ON `allocations`.`id` = `groups`.`mt_group_allocation_id`
            LEFT JOIN {$ingot_db_name}.`companies` as `company` ON `company`.`application_id` = `apps`.`id`
            LEFT JOIN {$ingot_db_name}.`watch_list_mt_accounts` as `watch_lists` ON `watch_lists`.`mt_account_id` = `accounts`.`id`
            LEFT JOIN {$ingot_db_name}.`countries` as `country` ON `ingot_users`.`country_id` = `country`.`id`
            LEFT JOIN {$ingot_db_name}.`app_classifications` as `classifications` ON `classifications`.`application_id` = `apps`.`id`
            LEFT JOIN {$ingot_db_name}.`classification_options` `options` ON `options`.`id` = `classifications`.`classification_option_id`
            LEFT JOIN {$ingot_db_name}.`trading_platforms` as `platform` ON `platform`.`id` = `groups`.`trading_platform_id`
            LEFT JOIN {$ingot_db_name}.`app_wallets` as `app_wallet` ON `app_wallet`.`application_id` = `apps`.`id`
            LEFT JOIN {$ingot_db_name}.`currencies` as `wallet_currency` ON `app_wallet`.`currency_id` = `wallet_currency`.`id`
			LEFT JOIN `application_payment_gateways` as `application_payment_gateways` on `apps`.`id` = `application_payment_gateways`.`id`
			LEFT JOIN {$ingot_db_name}.`currencies` as `mt_currency` ON `mt_currency`.`id` = `groups`.`currency_id`

            WHERE `groups`.`account_type` = 'real'
            and `accounts`.`hidden` = FALSE
            and `accounts`.`deleted_at` IS NULL
            and `ingot_users`.`deleted_at` IS NULL
            and `apps`.`deleted_at` IS NULL
            and `app_wallet`.`deleted_at` IS NULL
            and `platform`.`name`= 'mt4'
            and `allocations`.`deleted_at` IS NULL
            and `groups`.`deleted_at` IS NULL

            GROUP BY
            `app_id`,
			`user_name`,
			`company_name`,
			`ingot_users`.`first_name`,
			`ingot_users`.`last_name`,
			`app_wallet`.`balance`,
			`city`,
			`login`,
			`company_name`,
			`client_type`,
			`platform`,
			`wallet_currency`,
			`mt_currency`,
			`account_created_at`,
			`country_id`,
			`mt_group_id`,
			`client_type`,
			`entity_id`,
			`platform_id`,
			`mt_group_allocation_id`,
			`allocation_name`,
			`entity_name`,
			`client_type_id`,
			`app_payment_gateways`,
			`margin`,
            `free_margin`,
            `equity`,
            `credit`,
            `mt_balance`
	 ");

        DB::statement("CREATE VIEW mt5_equity_report AS
       select CONCAT(`ingot_users`.`first_name`,' ',`ingot_users`.`last_name`) as `user_name`,
            `ingot_users`.`city` as `city`,
            `company`.`company_name` as `company_name`,
            `apps`.`id` as `app_id`,
            `accounts`.`login` as `login`,
            `options`.`display_name` as `client_type`,
            `platform`.`name` as `platform`,
            wallet_currency.code as `wallet_currency`,
             ROUND(`app_wallet`.`balance`, 2) as `wallet_balance`,
            mt_currency.code as `mt_currency`,
            ROUND(`mt_accounts`.`Margin`, 2) as `margin`,
            ROUND(`mt_accounts`.`MarginFree`, 2) as `free_margin`,
            ROUND(`mt_accounts`.`EQUITY`, 2) as `equity`,
            ROUND(`mt_accounts`.`CREDIT`, 2) as `credit`,
            ROUND(`mt_accounts`.`Balance`, 2) as `mt_balance`,
            `accounts`.`created_at` as `account_created_at`,
            `country`.`id` as `country_id`,
            `groups`.`id` as `mt_group_id`,
            MAX(`watch_lists`.`id`) as `watch_list_id`,
            `options`.`id` as `client_type_id`,
            `entity`.`id` as `entity_id`,
            `platform`.`id` as `platform_id`,
            `allocations`.`id` as `mt_group_allocation_id`,
            `allocations`.`name` as `allocation_name`,
            `entity`.`name` as `entity_name`,
 			application_payment_gateways.payment_gateways as `app_payment_gateways`

            from {$ingot_db_name}.`mt_accounts` as `accounts`
            JOIN {$ingot_db_name}.`mt_groups` as `groups` ON `groups`.`id` = `accounts`.`mt_group_id`
            LEFT JOIN {$ingot_db_name}.`mt_group_allocations` as `allocations` ON `allocations`.`id` = `groups`.`mt_group_allocation_id`
            JOIN {$ingot_db_name}.`applications` as `apps` ON `accounts`.`application_id` = `apps`.`id`
            JOIN {$mt5_db_name}.`mt5_accounts` as `mt_accounts` ON `accounts`.`login` = `mt_accounts`.`login`
            JOIN {$mt5_db_name}.`mt5_users` as `mt_users` ON `mt_accounts`.`login` = `mt_users`.`Login`
            LEFT JOIN {$ingot_db_name}.`affiliate_websites` as `affiliate_websites` ON `apps`.`affiliate_website_id` = `affiliate_websites`.`id`
            LEFT JOIN {$ingot_db_name}.`regulation_entities` as `entity` ON `affiliate_websites`.`regulation_entity_id` = `entity`.`id`
            LEFT JOIN {$ingot_db_name}.`companies` as `company` ON `company`.`application_id` = `apps`.`id`
            LEFT JOIN {$ingot_db_name}.`watch_list_mt_accounts` as `watch_lists` ON `watch_lists`.`mt_account_id` = `accounts`.`id`
            LEFT JOIN {$ingot_db_name}.`users` as `ingot_users` ON `ingot_users`.`application_id` = `apps`.`id`
            LEFT JOIN {$ingot_db_name}.`countries` as `country` ON `ingot_users`.`country_id` = `country`.`id`
            LEFT JOIN {$ingot_db_name}.`app_classifications` as `classifications` ON `classifications`.`application_id` = `apps`.`id`
            LEFT JOIN {$ingot_db_name}.`classification_options` `options` ON `options`.`id` = `classifications`.`classification_option_id`
            LEFT JOIN {$ingot_db_name}.`trading_platforms` as `platform` ON `platform`.`id` = `groups`.`trading_platform_id`
            LEFT JOIN {$ingot_db_name}.`app_wallets` as `app_wallet` ON `app_wallet`.`application_id` = `apps`.`id`
			LEFT join `application_payment_gateways` as `application_payment_gateways` on `apps`.`id` = `application_payment_gateways`.`id`
            LEFT JOIN {$ingot_db_name}.`currencies` as `wallet_currency` ON `app_wallet`.`currency_id` = `wallet_currency`.`id`
			LEFT JOIN {$ingot_db_name}.`currencies` as `mt_currency` ON `mt_currency`.`id` = `groups`.`currency_id`

            WHERE `groups`.`account_type` = 'real'
            and `accounts`.`hidden` = FALSE
            and `accounts`.`deleted_at` IS NULL
            and `ingot_users`.`deleted_at` IS NULL
            and `apps`.`deleted_at` IS NULL
            and `platform`.`name`= 'mt5'
            and `allocations`.`deleted_at` IS NULL
            and `groups`.`deleted_at` IS NULL
            and `apps`.`deleted_at` IS NULL

            GROUP BY
            `user_name`,
            `app_id`,
            `app_wallet`.`balance`,
            `city`,
             `login`,
            `company_name`,
            `app_id`,
            `client_type`,
            `platform`,
            `wallet_currency`,
            `mt_currency`,
            `account_created_at`,
            `country_id`,
            `mt_group_id`,
            `client_type_id`,
            `entity_id`,
            `platform_id`,
            `mt_group_allocation_id`,
            `allocation_name`,
            `entity_name`,
            `client_type`,
			`app_payment_gateways`,
			`margin`,
            `free_margin`,
            `equity`,
            `credit`,
            `mt_balance`
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
