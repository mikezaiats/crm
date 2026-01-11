<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterUserLogsEditCreatedAt extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('ALTER TABLE user_logs MODIFY COLUMN created_at TIMESTAMP NULL DEFAULT NULL');
        DB::statement('DELETE c1 FROM user_logs c1 INNER JOIN user_logs c2 WHERE c1.id > c2.id AND c1.created_at = c2.created_at');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_logs', function (Blueprint $table) {
        });
    }
}
