<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterMarketReportInstrumentsMakeNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('market_report_instruments', function (Blueprint $table) {
            $table->unsignedInteger('instrument_id')->nullable()->change();
            $table->float('close_price')->nullable()->change();
            $table->float('low_price')->nullable()->change();
            $table->float('high_price')->nullable()->change();
            $table->float('price_now')->nullable()->change();
            $table->integer('precision')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('market_report_instruments', function (Blueprint $table) {
        });
    }
}
