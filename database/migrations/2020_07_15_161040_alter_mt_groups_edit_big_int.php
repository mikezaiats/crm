<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterMtGroupsEditBigInt extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::getDoctrineSchemaManager()->getDatabasePlatform()->registerDoctrineTypeMapping('enum', 'string');

        Schema::disableForeignKeyConstraints();

        Schema::table('mt_groups', function (Blueprint $table) {
            $table->dropForeign(['mt_group_spec_id']);
        });

        Schema::enableForeignKeyConstraints();

        Schema::table('mt_group_specs', function (Blueprint $table) {
            $table->increments('id')->change();
        });

        Schema::table('mt_groups', function (Blueprint $table) {
            $table->unsignedInteger('mt_group_spec_id')->change();
            $table->foreign('mt_group_spec_id')->references('id')->on('mt_group_specs')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mt_groups', function (Blueprint $table) {
        });
    }
}
