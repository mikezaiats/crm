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
        Schema::table('app_payment_banks', function (Blueprint $table) {
            $table->string('bank_statement')->nullable()->after('mobile_provider');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('app_payment_banks', function (Blueprint $table) {
        });
    }
};
