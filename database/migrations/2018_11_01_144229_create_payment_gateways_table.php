<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentGatewaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('min_deposit')->nullable();
            $table->integer('max_deposit')->nullable();
            $table->string('max_withdrawal')->nullable();
            $table->string('deposit_fees')->nullable();
            $table->string('withdrawal_fees')->nullable();
            $table->string('icon');
            $table->json('currencies');
            $table->json('websites')->nullable();
            $table->enum('allow_withdraw', ['0', '1'])->default('0');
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
        Schema::dropIfExists('payment_gateways');
    }
}
