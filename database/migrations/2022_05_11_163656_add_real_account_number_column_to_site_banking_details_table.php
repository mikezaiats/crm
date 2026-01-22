<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRealAccountNumberColumnToSiteBankingDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('site_banking_details', function (Blueprint $table) {
            $table->string('real_account_number')->nullable()->after('beneficiary_account_number');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('site_banking_details', function (Blueprint $table) {
            $table->dropColumn('real_account_number');
        });
    }
}
