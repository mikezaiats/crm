<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTransactionsAddFromMtAccountId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedInteger('sender_mt_account_id')->nullable()->after('attachement');
            $table->foreign('sender_mt_account_id')->references('id')->on('mt_accounts')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('rec_mt_account_id')->nullable()->after('sender_mt_account_id');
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
        Schema::table('transactions', function (Blueprint $table) {
        });
    }
}
