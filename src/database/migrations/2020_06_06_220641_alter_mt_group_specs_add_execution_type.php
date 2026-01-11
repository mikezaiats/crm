<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterMtGroupSpecsAddExecutionType extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mt_group_specs', function (Blueprint $table) {
            $table->enum('execution_type', ['instant', 'request'])->default('instant')->after('authorized_regions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mt_group_specs', function (Blueprint $table) {
        });
    }
}
