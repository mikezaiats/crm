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
        Schema::whenTableDoesntHaveColumn('mt_groups', 'zero_risk_free_cutoff_date', function (Blueprint $table) {
            $table->date('zero_risk_free_cutoff_date')->nullable()->after('first_free_trader')->index();
            $table->index('first_free_trader');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableHasColumn('mt_groups', 'zero_risk_free_cutoff_date', function (Blueprint $table) {
            $table->dropColumn('zero_risk_free_cutoff_date');
        });
    }
};
