<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_login_logs', function (Blueprint $table) {
            $login_logs = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = $login_logs->introspectTable('user_login_logs');

            if (!$doctrineTable->hasIndex('user_login_logs_created_at_index')) {
                $table->index('created_at', 'user_login_logs_created_at_index');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
