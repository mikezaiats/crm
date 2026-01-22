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
        Schema::create('daily_app_wallets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('app_wallet_id');
            $table->foreign('app_wallet_id')->references('id')->on('app_wallets')->onUpdate('cascade')->onDelete('cascade');
            $table->string('balance')->default('00.00');
            $table->unsignedInteger('currency_id');
            $table->foreign('currency_id')->references('id')->on('currencies')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamp('created_at')->useCurrent()->index();
            $table->softDeletes();
            $table->index(['created_at', 'balance']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
