<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToMtAccountMamAttachedsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mt_account_mam_attacheds', function (Blueprint $table) {
            $table->enum('status', ['0', '1'])->after('mam_account_id')->default('1');
        });

        Schema::table('mt_account_mam_attacheds', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mt_account_mam_attacheds', function (Blueprint $table) {
        });
    }
}
