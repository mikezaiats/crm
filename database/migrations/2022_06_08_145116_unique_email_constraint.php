<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UniqueEmailConstraint extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('ALTER TABLE ingotbrokers.users ADD not_deleted BOOLEAN GENERATED ALWAYS AS (IF(deleted_at IS NULL, 1, null)) VIRTUAL');
        DB::statement('ALTER TABLE ingotbrokers.users ADD CONSTRAINT users_unique UNIQUE KEY (email,not_deleted)');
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
