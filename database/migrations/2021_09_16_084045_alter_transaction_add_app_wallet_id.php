<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTransactionAddAppWalletId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedInteger('app_wallet_id')->after('rec_mt_account_id')->nullable();
            $table->foreign('app_wallet_id')->references('id')->on('app_wallets')->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::table('transaction_logs', function (Blueprint $table) {
            $table->unsignedInteger('app_wallet_id')->after('rec_mt_account_id')->nullable();
            $table->foreign('app_wallet_id')->references('id')->on('app_wallets')->onDelete('cascade')->onUpdate('cascade');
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
