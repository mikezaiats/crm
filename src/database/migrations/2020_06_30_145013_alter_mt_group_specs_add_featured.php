<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterMtGroupSpecsAddFeatured extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mt_group_specs', function (Blueprint $table) {
            $table->text('description')->after('execution_type')->nullable();
            $table->enum('featured', ['0', '1'])->default('0')->after('execution_type');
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
