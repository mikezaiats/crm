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
        Schema::table('jobs', function (Blueprint $table) {
            $jobs = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = $jobs->introspectTable('jobs');

            if (!$doctrineTable->hasIndex('reserved_at')) {
                $table->index('reserved_at');
            }

            if (!$doctrineTable->hasIndex('available_at')) {
                $table->index('available_at');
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
        Schema::table('jobs', function (Blueprint $table) {
        });
    }
};
