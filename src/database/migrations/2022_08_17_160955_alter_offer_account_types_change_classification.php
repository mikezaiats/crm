
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('UPDATE `offer_account_types` SET `classification` = 2 WHERE `classification` = 3; ');
        DB::statement("ALTER TABLE `offer_account_types` CHANGE `classification`  `classification` ENUM('1','2') DEFAULT null;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
