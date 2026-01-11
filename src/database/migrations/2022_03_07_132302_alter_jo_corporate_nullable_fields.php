<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterJoCorporateNullableFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('company_extras', function (Blueprint $table) {
            $table->boolean('is_parent')->nullable()->change();
            $table->unsignedInteger('nationality_id')->nullable()->change();
            $table->unsignedInteger('company_sector_id')->nullable()->change();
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
}
