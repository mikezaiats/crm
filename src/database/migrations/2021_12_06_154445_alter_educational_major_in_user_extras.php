<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterEducationalMajorInUserExtras extends Migration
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
            $table->dropForeign('user_jscs_educational_major_id_foreign');
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        });

        Schema::table('user_extras', function (Blueprint $table) {
            $table->renameColumn('educational_major_id', 'educational_major');
        });

        Schema::table('user_extras', function (Blueprint $table) {
            $table->string('educational_major')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_extras', function (Blueprint $table) {
        });
    }
}
