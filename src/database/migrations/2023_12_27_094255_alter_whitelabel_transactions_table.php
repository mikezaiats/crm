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
        Schema::whenTableDoesntHaveColumn('whitelabel_transactions', 'to_account_number', function (Blueprint $table) {
            $table->string('to_account_number')->nullable()->after('account_number');
        });

        Schema::table('whitelabel_transactions', function (Blueprint $table) {
            $table->string('account_name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableHasColumn('whitelabel_transactions', 'to_account_number', function (Blueprint $table) {
            $table->dropColumn('to_account_number');
        });

        Schema::table('whitelabel_transactions', function (Blueprint $table) {
            $table->string('account_name')->nullable(false)->change();
        });
    }
};
