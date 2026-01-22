<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RenameMtGroupSpecsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::rename('offer_account_types', 'offer_account_types_backup');
        Schema::rename('mt_group_specs', 'offer_account_types');

        DB::statement('SET foreign_key_checks=0');
        Schema::drop('offer_account_types_backup');
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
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
