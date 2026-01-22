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
        Schema::table('app_types', function (Blueprint $table) {
            $app_types = Schema::getConnection()->getDoctrineSchemaManager();

            $doctrineTable = $app_types->introspectTable('app_types');

            if (!$doctrineTable->hasIndex('app_types_name_index')) {
                $table->index('name', 'app_types_name_index');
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
