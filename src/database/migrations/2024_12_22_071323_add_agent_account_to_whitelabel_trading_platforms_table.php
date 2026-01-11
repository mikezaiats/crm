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
        Schema::whenTableDoesntHaveColumn('whitelabel_trading_platforms', 'agent_account', function (Blueprint $table) {
            $table->string('agent_account')->nullable()->after('cash_account');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableHasColumn('whitelabel_trading_platforms', 'agent_account', function (Blueprint $table) {
            $table->dropColumn('agent_account');
        });
    }
};
