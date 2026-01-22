<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterMtGroupsAddAllowLevarageOnReg extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mt_groups', function (Blueprint $table) {
            $table->enum('allow_leverage_on_reg', ['0', '1'])->after('allow_change_leverage')->default(0);
        });

        DB::statement("UPDATE `mt_groups` SET `allow_leverage_on_reg` = '1' WHERE `mt_groups`.`account_type` = 'demo';");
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
