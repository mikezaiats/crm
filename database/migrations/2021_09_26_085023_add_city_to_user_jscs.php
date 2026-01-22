<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddCityToUserJscs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_jscs', function (Blueprint $table) {
            $table->unsignedInteger('state_id')->nullable()->after('arabic_name');
            $table->foreign('state_id')->references('id')->on('states')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedInteger('business_city')->nullable()->after('business_address');
            $table->foreign('business_city')->references('id')->on('states')->onUpdate('cascade')->onDelete('cascade');

            DB::statement("
            ALTER TABLE user_jscs CHANGE politically_person politically_person  ENUM('0','1') DEFAULT null
        ");
            DB::statement("
            ALTER TABLE user_jscs CHANGE trading_on_behalf trading_on_behalf  ENUM('0','1') DEFAULT null
        ");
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
