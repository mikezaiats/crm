<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mt_groups', function (Blueprint $table) {
            $table->tinyInteger('status')->after('ib_code')->default(1)->comment('1: Active, 0: Inactive');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mt_groups', function (Blueprint $table) {
        });
    }
};
