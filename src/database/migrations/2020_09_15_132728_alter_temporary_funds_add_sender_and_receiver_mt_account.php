<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTemporaryFundsAddSenderAndReceiverMtAccount extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temporary_funds', function (Blueprint $table) {
            $table->unsignedInteger('sender_mt_account_id')->nullable();
            $table->foreign('sender_mt_account_id')->references('id')->on('mt_accounts')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('rec_mt_account_id')->nullable();
            $table->foreign('rec_mt_account_id')->references('id')->on('mt_accounts')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temporary_funds', function (Blueprint $table) {
        });
    }
}
