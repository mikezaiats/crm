<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterWatchListAccountsDeleteMtAccountId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('watch_list_accounts', function (Blueprint $table) {
            $table->dropForeign('watch_list_accounts_mt_account_id_foreign');
            $table->dropColumn('mt_account_id');
            $table->unsignedInteger('application_id')->after('watch_list_id');
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('watch_list_accounts', function (Blueprint $table) {
        });
    }
}
