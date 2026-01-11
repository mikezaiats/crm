<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ModifySlidersChnageAlignment extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("UPDATE `sliders` SET  `alignment` = 'center';");
        DB::statement("ALTER TABLE `sliders` CHANGE `alignment` `alignment` ENUM('start','center','end') CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT 'center';");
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
