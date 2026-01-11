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
        Schema::table('countries', function (Blueprint $table) {
            $countries = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = $countries->introspectTable('countries');

            if (!$doctrineTable->hasIndex('country_code')) {
                $table->index('country_code');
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
