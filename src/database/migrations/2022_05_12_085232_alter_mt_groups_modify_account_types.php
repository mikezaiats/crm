<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AlterMtGroupsModifyAccountTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE mt_groups CHANGE COLUMN account_type account_type ENUM('demo', 'real', 'agent', 'mam', 'pamm', 'lamm', 'demo-whitelabel', 'real-whitelabel', 'wallet', 'slave') NOT NULL");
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
