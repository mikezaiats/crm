<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTradingPlatformConfigurationsRenameTableAndAddAffWebsiteId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::rename('trading_platform_configurations', 'trading_platform_configs');

        Schema::table('trading_platform_configs', function (Blueprint $table) {
            $table->unsignedInteger('affiliate_website_id')->nullable()->after('trading_platform_id');
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
