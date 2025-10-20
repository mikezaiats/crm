<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterMtAccountsTableAddMtGroupId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mt_accounts', function (Blueprint $table) {
            $table->unsignedInteger('mt_group_id')->nullable()->after('application_id');
            $table->foreign('mt_group_id')->references('id')->on('mt_groups');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mt_accounts', function (Blueprint $table) {
        });
    }
}
