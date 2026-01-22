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
        Schema::whenTableDoesntHaveColumn('app_relation_logs', 'closer_updated_at', function (Blueprint $table) {
            $table->dateTime('closer_updated_at')->nullable()->after('follower_updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableHasColumn('app_relation_logs', 'closer_updated_at', function (Blueprint $table) {
            $table->dropColumn('closer_updated_at');
        });
    }
};
