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
        if (Schema::hasTable('ib_offer_config_details') && !Schema::hasTable('ib_offer_scenario_details')) {
            Schema::rename('ib_offer_config_details', 'ib_offer_scenario_details');
        }

        if (!Schema::hasColumn('ib_offer_scenario_details', 'agent_category_id')) {
            Schema::table('ib_offer_scenario_details', function (Blueprint $table) {
                $table->unsignedInteger('agent_category_id')->after('ib_commission')->nullable();
                $table->foreign('agent_category_id')->references('id')->on('agent_categories')->onDelete('cascade');
            });
        }

        try {
            DB::statement('ALTER TABLE ib_offer_scenario_details DROP FOREIGN KEY ib_offer_config_details_offer_config_id_foreign');
        } catch (Exception $exception) {
        }

        try {
            DB::statement('ALTER TABLE ib_offer_scenario_details DROP FOREIGN KEY ib_offer_config_details_offer_config_detail_id_foreign');
        } catch (Exception $exception) {
        }

        # TO BE DROPPED LATER

        //        if (Schema::hasColumn('ib_offer_scenario_details', 'offer_config_id')) {
        //            Schema::table('ib_offer_scenario_details' , function (Blueprint $table) {
        //                $table->dropColumn('offer_config_id');
        //            });
        //        }

        if (Schema::hasColumn('ib_offer_scenario_details', 'offer_scenario_id')) {
            Schema::table('ib_offer_scenario_details', function (Blueprint $table) {
                $table->dropColumn('offer_scenario_id');
            });
        }

        Schema::table('ib_offer_scenario_details', function (Blueprint $table) {
            $table->unsignedInteger('offer_scenario_id')->nullable()->after('parent_app_id');
            $table->foreign('offer_scenario_id')->references('id')->on('offer_scenarios')->onDelete('cascade');
        });

        # TO BE DROPPED LATER

        //        if (Schema::hasColumn('ib_offer_scenario_details', 'offer_config_detail_id')) {
        //            Schema::table('ib_offer_scenario_details' , function (Blueprint $table) {
        //                $table->dropColumn('offer_config_detail_id');
        //            });
        //        }

        if (Schema::hasColumn('ib_offer_scenario_details', 'offer_scenario_detail_id')) {
            Schema::table('ib_offer_scenario_details', function (Blueprint $table) {
                $table->dropColumn('offer_scenario_detail_id');
            });
        }

        Schema::table('ib_offer_scenario_details', function (Blueprint $table) {
            $table->unsignedInteger('offer_scenario_detail_id')->nullable()->after('parent_app_id');
            $table->foreign('offer_scenario_detail_id')->references('id')->on('offer_scenario_details')->onDelete('cascade');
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
