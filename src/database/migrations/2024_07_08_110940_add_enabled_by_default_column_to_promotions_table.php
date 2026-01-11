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
        Schema::whenTableDoesntHaveColumn('promotions', 'enabled_by_default', function (Blueprint $table) {
            $table->boolean('enabled_by_default')
                ->after('amount')
                ->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableHasColumn('promotions', 'enabled_by_default', function (Blueprint $table) {
            $table->dropColumn('enabled_by_default');
        });
    }
};
