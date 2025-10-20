<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterAffiliateWebsiteConfigsRemoveUniqu extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('ALTER TABLE `ingotbrokers`.`affiliate_website_configs` DROP INDEX `affiliate_website_configurations_affiliate_website_id_key_unique`, 
        ADD INDEX `affiliate_website_configs_affiliate_website_id_key_unique` (`affiliate_website_id`) USING BTREE;');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('affiliate_website_configs', function (Blueprint $table) {
        });
    }
}
