<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateGetParentHierarchyFunction extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $function = '
            DROP FUNCTION IF exists getParent;
            CREATE FUNCTION getParent(child INT)
            Returns int
            DETERMINISTIC
            BEGIN
            declare tmp int;
            select sub.parent_app_id into tmp from app_relations as sub where sub.child_app_id = child;
            return tmp;
            END
        ';
        DB::unprepared($function);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::unprepared('DROP FUNCTION IF exists getParent;');
    }
}
