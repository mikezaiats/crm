<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfferScenariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offer_scenarios', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('offer_account_type_id');
            $table->foreign('offer_account_type_id')->references('id')->on('offer_account_types')->onDelete('cascade')->onUpdate('cascade');
            $table->string('name');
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
        Schema::dropIfExists('offer_scenarios');
    }
}
