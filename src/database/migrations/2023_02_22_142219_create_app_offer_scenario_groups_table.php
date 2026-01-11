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
        Schema::create('app_offer_scenario_groups', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('app_offer_id');
            $table->foreign('app_offer_id')->references('id')->on('app_offers')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedInteger('offer_scenario_group_id');
            $table->foreign('offer_scenario_group_id')->references('id')->on('offer_scenario_groups')->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('app_offer_scenario_groups');
    }
};
