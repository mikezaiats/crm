<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTradingPlatformNumberingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trading_platform_numberings', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('regulation_entity_id');
            $table->foreign('regulation_entity_id')->references('id')->on('regulation_entities')->onUpdate('cascade')->onDelete('cascade');
            $table->integer('minimum');
            $table->integer('maximum');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trading_platform_numberings');
    }
}
