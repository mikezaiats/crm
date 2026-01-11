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
        Schema::table('offer_scenarios', function (Blueprint $table) {
            $table->unsignedInteger('offer_scenario_group_id')->after('calculation_model')->nullable();
            $table->foreign('offer_scenario_group_id')->references('id')->on('offer_scenario_groups')->onUpdate('cascade')->onDelete('cascade');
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
