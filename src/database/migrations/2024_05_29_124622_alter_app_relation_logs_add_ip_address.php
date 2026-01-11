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
        Schema::table('app_relation_logs', function (Blueprint $table) {
            $table->ipAddress('ip_address')->nullable()->after('executed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
