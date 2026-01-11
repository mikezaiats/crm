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
        DB::statement('ALTER TABLE commission_transactions DROP FOREIGN KEY commission_transactions_ib_offer_config_details_id_foreign');

        Schema::table('commission_transactions', function (Blueprint $table) {
            $table->renameColumn('ib_offer_config_details_id', 'ib_offer_scenario_details_id');
            $table->foreign('ib_offer_scenario_details_id')->references('id')->on('ib_offer_scenario_details')->onDelete('cascade')->onUpdate('cascade');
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
