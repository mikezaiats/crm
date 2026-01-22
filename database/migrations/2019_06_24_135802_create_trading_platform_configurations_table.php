<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTradingPlatformConfigurationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trading_platform_configurations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('trading_platform_id');
            $table->foreign('trading_platform_id')->references('id')->on('trading_platforms')->onDelete('cascade')->onUpdate('cascade');
            $table->string('key');
            $table->string('value')->nullable();
            $table->unique(['trading_platform_id', 'key']);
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
        Schema::dropIfExists('trading_platform_configurations');
    }
}
