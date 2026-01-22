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
        Schema::table('commission_transactions', function (Blueprint $table) {
            $table->string('wallet_balance_after_transaction')->after('commission')->nullable();
            $table->unsignedInteger('wallet_currency_after_transaction')->after('wallet_balance_after_transaction')->nullable();
            $table->foreign('wallet_currency_after_transaction', 'commission_txr_wallet_currency_after_txr')->references('id')->on('currencies')->onUpdate('cascade')->onDelete('cascade');
            $table->string('usd_amount')->nullable()->after('commission');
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
};
