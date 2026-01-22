<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarketReportInstrumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('market_report_instruments', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('market_report_id');
            $table->foreign('market_report_id')->references('id')->on('market_reports')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('instrument_id');
            $table->foreign('instrument_id')->references('id')->on('instruments')->onUpdate('cascade')->onDelete('cascade');

            $table->longText('description')->nullable();
            $table->string('title')->nullable();
            $table->float('close_price');
            $table->float('low_price');
            $table->float('high_price');
            $table->float('price_now');
            $table->float('stop_level')->default(0);
            $table->string('image')->nullable();
            $table->string('comment')->nullable();
            $table->string('trend')->nullable();
            $table->integer('precision');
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
        Schema::dropIfExists('market_report_instruments');
    }
}
