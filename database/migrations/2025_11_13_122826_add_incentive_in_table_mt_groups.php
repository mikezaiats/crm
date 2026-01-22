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
            if (!Schema::hasColumn('mt_groups', 'incentive')) {
                $table->boolean('incentive')->default(0)->after('first_free_trader');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mt_groups', function (Blueprint $table) {
            if (Schema::hasColumn('mt_groups', 'incentive')) {
                $table->dropColumn('incentive');
            }
        });
    }
};
