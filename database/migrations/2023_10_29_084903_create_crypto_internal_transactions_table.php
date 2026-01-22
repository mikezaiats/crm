<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('crypto_internal_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('executed_by')->nullable();
            $table->foreign('executed_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->enum('type', ['funding', 'internal-transfer', 'swaps', 'settlements']);
            $table->string('from');
            $table->string('to');
            $table->string('tx_hash');
            $table->string('amount');
            $table->unsignedInteger('payment_gateway_id')->nullable();
            $table->foreign('payment_gateway_id')->references('id')->on('payment_gateways')->onUpdate('cascade')->onDelete('cascade');
            $table->text('comment')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('internal_transactions');
    }
};
