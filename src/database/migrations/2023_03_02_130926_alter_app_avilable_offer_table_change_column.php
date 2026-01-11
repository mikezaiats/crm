<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        try {
            DB::statement('ALTER TABLE app_available_offers DROP FOREIGN KEY app_available_offers_ib_offer_scenario_id_foreign');
        } catch (Exception $exception) {
        }

        # TO BE DROPPED LATER

        //        if (Schema::hasColumn('app_available_offers', 'ib_offer_scenario_id')) {
        //            Schema::table('app_available_offers', function (Blueprint $table){
        //                $table->dropColumn('ib_offer_scenario_id');
        //            });
        //        }

        if (Schema::hasColumn('app_available_offers', 'app_offer_scenario_group_id')) {
            Schema::table('app_available_offers', function (Blueprint $table) {
                $table->dropColumn('app_offer_scenario_group_id');
            });
        }

        Schema::table('app_available_offers', function (Blueprint $table) {
            $table->unsignedInteger('app_offer_scenario_group_id')->nullable()->after('app_offer_id');
            $table->foreign('app_offer_scenario_group_id')->references('id')->on('app_offer_scenario_groups')->onUpdate('cascade')->onDelete('cascade');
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
};
