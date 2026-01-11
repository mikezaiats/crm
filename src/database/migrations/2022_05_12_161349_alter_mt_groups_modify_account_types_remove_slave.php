<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AlterMtGroupsModifyAccountTypesRemoveSlave extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("UPDATE `mt_groups` SET `account_type` = 'real' WHERE `mt_groups`.`account_type` = 'slave';");

        DB::statement("ALTER TABLE mt_groups CHANGE COLUMN account_type account_type ENUM('demo', 'real', 'agent', 'mam', 'pamm', 'lamm', 'demo-whitelabel', 'real-whitelabel', 'wallet') NOT NULL");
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
