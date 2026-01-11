<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('complaint_rates', function (Blueprint $table) {
            DB::statement("ALTER TABLE complaint_rates MODIFY COLUMN `rate` ENUM('0', '1', '2', '3', '4', '5') DEFAULT '1'");

            DB::table('complaint_rates') ->where('rate', '3') ->update(['rate' => '5']);

            DB::table('complaint_rates') ->where('rate', '2') ->update(['rate' => '4']);

            DB::table('complaint_rates') ->where('rate', '1') ->update(['rate' => '3']);

            DB::table('complaint_rates') ->where('rate', '0') ->update(['rate' => '1']);

            DB::statement("ALTER TABLE complaint_rates MODIFY COLUMN `rate` ENUM('1', '2', '3', '4', '5') DEFAULT '1'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaint_rates', function (Blueprint $table) {
            DB::statement("ALTER TABLE complaint_rates MODIFY COLUMN `rate` ENUM('0', '1', '2', '3', '4', '5') DEFAULT '0'");
        });
    }
};
