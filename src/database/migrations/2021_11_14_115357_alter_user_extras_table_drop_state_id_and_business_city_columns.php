<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterUserExtrasTableDropStateIdAndBusinessCityColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_extras', function (Blueprint $table) {
            DB::statement('SET FOREIGN_KEY_CHECKS = 0');
            $table->dropForeign('user_jscs_state_id_foreign');
            $table->dropForeign('user_jscs_business_city_foreign');
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');

            $table->dropColumn('state_id');
            $table->dropColumn('business_city');
        });

        Schema::dropIfExists('states');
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
