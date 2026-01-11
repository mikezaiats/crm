<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterCareersTableDropAddColomns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('careers', function (Blueprint $table) {
            $table->dropForeign('careers_nationality_id_foreign');
            $table->dropColumn('first_name');
            $table->dropColumn('last_name');
            $table->dropColumn('nationality_id');
            $table->dropColumn('marital_status');
            $table->string('name')->after('id');
            $table->string('phone')->after('name');
            $table->string('title')->after('country_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('careers', function (Blueprint $table) {
        });
    }
}
