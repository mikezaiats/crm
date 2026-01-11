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
        Schema::create('payment_gateway_withdrawal_limits', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('payment_gateway_id');
            $table->foreign('payment_gateway_id')
                ->references('id')
                ->on('payment_gateways')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->json('countries')->nullable();
            $table->enum('limit_type', ['amount', 'count']);
            $table->enum('limit_interval', ['daily', 'weekly', 'monthly']);
            $table->decimal('limit_value', 15, 5);
            $table->boolean('enabled')->default(true);
            $table->boolean('notify_on_limit_reached')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateway_withdrawal_limits');
    }
};
