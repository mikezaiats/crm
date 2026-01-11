<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusAndThumbnailToMarketReportTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('market_report_types', function (Blueprint $table) {
            $table->string('thumbnail')->nullable()->after('multi_section');
            $table->enum('status', ['0', '1'])->default('1')->after('thumbnail');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('market_report_types', function (Blueprint $table) {
        });
    }
}
