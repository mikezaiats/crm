<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIbOfferScenariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ib_offer_scenarios', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('offer_scenario_id')->nullable();
            $table->foreign('offer_scenario_id')->references('id')->on('offer_scenarios')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedInteger('offer_config_id');
            $table->foreign('offer_config_id')->references('id')->on('offers_config')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedInteger('app_offer_id');
            $table->foreign('app_offer_id')->references('id')->on('app_offers')->cascadeOnUpdate()->cascadeOnDelete();
            $table->softDeletes();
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
        Schema::dropIfExists('ib_offer_scenarios');
    }
}
