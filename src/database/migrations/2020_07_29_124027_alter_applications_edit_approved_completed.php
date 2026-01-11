<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterApplicationsEditApprovedCompleted extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE `applications` CHANGE `approved` `approved` ENUM('-1','0','1','2') CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0';");
        DB::statement("ALTER TABLE `applications` CHANGE `completed` `completed` ENUM('0','1','2') CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT '0';");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('applications', function (Blueprint $table) {
        });
    }
}
