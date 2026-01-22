<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWatchListMtAccounts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('watch_list_mt_accounts', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('watch_list_id');
            $table->foreign('watch_list_id')->references('id')->on('watch_lists')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('mt_account_id');
            $table->foreign('mt_account_id')->references('id')->on('mt_accounts')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('watch_list_mt_accounts');
    }
}
