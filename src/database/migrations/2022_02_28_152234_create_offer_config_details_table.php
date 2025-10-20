<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfferConfigDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offer_config_details', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('offer_config_id');
            $table->foreign('offer_config_id')->references('id')->on('offers_config')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('security_id');
            $table->foreign('security_id')->references('id')->on('securities')->onDelete('cascade')->onUpdate('cascade');
            $table->double('markup')->nullable()->default(0);
            $table->double('lp')->nullable()->default(0);
            $table->double('max_referral_and_ib_commission')->nullable()->default(0);
            $table->string('values_type');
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
        Schema::dropIfExists('offer_config_details');
    }
}
