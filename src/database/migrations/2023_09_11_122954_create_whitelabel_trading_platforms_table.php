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
        Schema::create('whitelabel_trading_platforms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('whitelabel_id');
            $table->foreign('whitelabel_id')->references('id')->on('whitelabels')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('trading_platform_id');
            $table->foreign('trading_platform_id')->references('id')->on('trading_platforms')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedBigInteger('trading_server_id');
            $table->foreign('trading_server_id')->references('id')->on('trading_servers')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('whitelabel_trading_platforms');
    }
};
