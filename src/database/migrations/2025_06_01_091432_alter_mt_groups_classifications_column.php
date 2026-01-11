<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `mt_groups` MODIFY `classification` ENUM('retail', 'wholesales', 'testing') DEFAULT 'retail'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
