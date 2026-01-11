<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterIbOffersMtAccountIdCascadeDelete extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ib_offers', function (Blueprint $table) {
            $table->dropForeign(['mt_account_id']);
        });

        Schema::table('ib_offers', function (Blueprint $table) {
            $table->foreign('mt_account_id')->references('id')->on('mt_accounts')->onDelete('cascade')->onUpdate('cascade');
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
