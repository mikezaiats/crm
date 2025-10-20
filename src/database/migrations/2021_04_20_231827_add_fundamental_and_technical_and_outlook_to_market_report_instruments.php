<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFundamentalAndTechnicalAndOutlookToMarketReportInstruments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('market_report_instruments', function (Blueprint $table) {
            $table->text('fundamental')->after('description')->nullable();
            $table->text('outlook')->nullable()->after('fundamental');
            $table->json('technical_analysis')->nullable()->after('outlook');
            $table->json('outlook_analysis')->nullable()->after('technical_analysis');
            // $table->dropColumn('close_price');
            // $table->dropColumn('low_price');
            // $table->dropColumn('high_price');
            // $table->dropColumn('price_now');
            // $table->dropColumn('comment');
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
