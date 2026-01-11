<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterTradingPlatformConfigsRemoveUniqueKey extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('trading_platform_configs', function (Blueprint $table) {
            DB::statement('ALTER TABLE `ingotbrokers`.`trading_platform_configs` DROP INDEX `trading_platform_configurations_trading_platform_id_key_unique`, 
            ADD INDEX `trading_platform_configurations_trading_platform_id_key_unique` (`trading_platform_id`) USING BTREE;');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trading_platform_configs', function (Blueprint $table) {
        });
    }
}
