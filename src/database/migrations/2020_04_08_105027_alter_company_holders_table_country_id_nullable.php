<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterCompanyHoldersTableCountryIdNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('company_holders', function (Blueprint $table) {
            $table->unsignedInteger('country_id')->index()->nullable()->change();
            $table->unsignedInteger('citizenship_id')->index()->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('company_holders', function (Blueprint $table) {
        });
    }
}
