<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('offer_scenario_details', 'offer_config_id')) {
            Schema::table('offer_scenario_details', function (Blueprint $table) {
                $table->dropColumn('offer_config_id');
            });
        }

        if (Schema::hasColumn('mt_groups', 'offer_config_id')) {
            Schema::table('mt_groups', function (Blueprint $table) {
                $table->dropColumn('offer_config_id');
            });
        }

        if (Schema::hasColumn('ib_offer_scenarios', 'offer_config_id')) {
            Schema::table('ib_offer_scenarios', function (Blueprint $table) {
                $table->dropColumn('offer_config_id');
            });
        }

        if (Schema::hasColumn('ib_offer_scenario_details', 'offer_config_id')) {
            Schema::table('ib_offer_scenario_details', function (Blueprint $table) {
                $table->dropColumn('offer_config_id');
            });
        }

        if (Schema::hasColumn('ib_offer_scenario_details', 'offer_config_detail_id')) {
            Schema::table('ib_offer_scenario_details', function (Blueprint $table) {
                $table->dropColumn('offer_config_detail_id');
            });
        }

        if (Schema::hasColumn('ib_offer_scenario_details', 'offer_config_detail_id')) {
            Schema::table('ib_offer_scenario_details', function (Blueprint $table) {
                $table->dropColumn('offer_config_detail_id');
            });
        }

        if (Schema::hasColumn('app_available_offers', 'ib_offer_scenario_id')) {
            Schema::table('app_available_offers', function (Blueprint $table) {
                $table->dropColumn('ib_offer_scenario_id');
            });
        }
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
