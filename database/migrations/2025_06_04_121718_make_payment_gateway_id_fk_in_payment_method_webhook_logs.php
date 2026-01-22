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
        Schema::table('payment_method_webhook_logs', function (Blueprint $table) {
            $table->foreign('payment_gateway_id')
            ->references('id')
            ->on('payment_gateways')
            ->cascadeOnUpdate()
            ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_method_webhook_logs', function (Blueprint $table) {
        });
    }
};
