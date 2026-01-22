<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIbOfferConfigDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ib_offer_config_details', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('app_offer_id');
            $table->foreign('app_offer_id')->references('id')->on('app_offers')->cascadeOnUpdate()->cascadeOnDelete();

            $table->unsignedInteger('offer_config_detail_id');
            $table->foreign('offer_config_detail_id')->references('id')->on('offer_config_details')->cascadeOnUpdate()->cascadeOnDelete();

            $table->unsignedInteger('offer_config_id');
            $table->foreign('offer_config_id')->references('id')->on('offers_config')->cascadeOnUpdate()->cascadeOnDelete();

            $table->unsignedInteger('parent_app_id')->nullable();
            $table->foreign('parent_app_id')->references('id')->on('applications')->onDelete('cascade')->onUpdate('cascade');

            $table->double('ib_commission')->nullable()->default(0);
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
        Schema::dropIfExists('ib_offer_config_details');
    }
}
