<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableWatchListAccountsRenameToWatchListApplications extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('watch_list_accounts', function (Blueprint $table) {
            Schema::rename('watch_list_accounts', 'watch_list_applications');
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
