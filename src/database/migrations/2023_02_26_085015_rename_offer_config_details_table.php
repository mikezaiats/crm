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
        # rename table
        if (Schema::hasTable('offer_config_details') && !Schema::hasTable('offer_scenario_details')) {
            Schema::rename('offer_config_details', 'offer_scenario_details');
        }

        # rename column
        if (Schema::hasColumn('offer_scenario_details', 'max_referral_and_ib_commission')) {
            Schema::table('offer_scenario_details', function (Blueprint $table) {
                $table->renameColumn('max_referral_and_ib_commission', 'max_commission');
            });
        }

        try {
            DB::statement('ALTER TABLE offer_scenario_details DROP FOREIGN KEY offer_config_details_offer_config_id_foreign');
        } catch (Exception $exception) {
        }

        if (Schema::hasColumn('offer_scenario_details', 'offer_scenario_id')) {
            Schema::table('offer_scenario_details', function (Blueprint $table) {
                $table->dropColumn('offer_scenario_id');
            });
        }

        Schema::table('offer_scenario_details', function (Blueprint $table) {
            $table->unsignedInteger('offer_scenario_id')->nullable();
            $table->foreign('offer_scenario_id')
                ->references('id')
                ->on('offer_scenarios')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        Schema::table('offer_scenarios', function (Blueprint $table) {
            $table->unsignedInteger('mt_group_id')->after('currency_id')->nullable();
            $table->foreign('mt_group_id')->references('id')->on('mt_groups')->onUpdate('cascade')->onDelete('cascade');
        });

        DB::statement('ALTER TABLE mt_groups DROP FOREIGN KEY mt_groups_offer_config_id_foreign');

        # TO BE DROPPED LATER

        //        Schema::table('mt_groups', function (Blueprint $table) {
        //            $table->dropColumn('offer_config_id');
        //        });

        DB::statement('ALTER TABLE ib_offer_scenarios DROP FOREIGN KEY ib_offer_scenarios_offer_config_id_foreign');

        # TO BE DROPPED LATER

        //        Schema::table('ib_offer_scenarios', function (Blueprint $table) {
        //            $table->dropColumn('offer_config_id');
        //        });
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
