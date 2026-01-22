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
        Schema::table('verify_crypto_wallets', function (Blueprint $table) {
            $table->unsignedInteger('app_payment_gateway_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('app_payment_gateway_id', function (Blueprint $table) {
        });
    }
};
