<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompanyToUserJscsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_extras', function (Blueprint $table) {
            $table->integer('bta_id')->after('arabic_name')->unique()->nullable();
            $table->string('user_name')->after('bta_id')->unique()->nullable();
            $table->string('company')->after('trading_poa')->nullable();
            $table->string('website')->after('company')->nullable();
            $table->string('additional_info')->after('website')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_jscs', function (Blueprint $table) {
        });
    }
}
