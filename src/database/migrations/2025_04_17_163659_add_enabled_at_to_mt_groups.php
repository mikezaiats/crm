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
            $table->tinyInteger('enabled_for')->comment('1: Web, 2: Mobile App, 3: All')->default(3)->after('status');
            $table->index(['enabled_for']);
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
