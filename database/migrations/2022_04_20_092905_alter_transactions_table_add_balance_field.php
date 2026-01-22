<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTransactionsTableAddBalanceField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('wallet_balance_after_transaction')->after('usd_amount')->nullable();
            $table->unsignedInteger('wallet_currency_after_transaction')->after('wallet_balance_after_transaction')->nullable();
            $table->foreign('wallet_currency_after_transaction')->references('id')->on('currencies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('original_transactions', function (Blueprint $table) {
            $table->string('wallet_balance_after_transaction')->after('rec_amount')->nullable();
            $table->unsignedInteger('wallet_currency_after_transaction')->after('wallet_balance_after_transaction')->nullable();
            $table->foreign('wallet_currency_after_transaction')->references('id')->on('currencies')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
