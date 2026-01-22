<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSiteBankIdColumnToTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedInteger('site_bank_id')->nullable()->after('app_payment_id');
            $table->foreign('site_bank_id')->references('id')->on('site_banking_details');
        });

        Schema::table('transaction_logs', function (Blueprint $table) {
            $table->unsignedInteger('site_bank_id')->nullable()->after('app_payment_id');
            $table->foreign('site_bank_id')->references('id')->on('site_banking_details');
        });

        Schema::table('temporary_funds', function (Blueprint $table) {
            $table->unsignedInteger('site_bank_id')->nullable()->after('app_payment_id');
            $table->foreign('site_bank_id')->references('id')->on('site_banking_details');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('site_bank_id');
        });

        Schema::table('transaction_logs', function (Blueprint $table) {
            $table->dropColumn('site_bank_id');
        });

        Schema::table('temporary_funds', function (Blueprint $table) {
            $table->dropColumn('site_bank_id');
        });
    }
}
