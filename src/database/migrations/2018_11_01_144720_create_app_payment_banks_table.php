<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppPaymentBanksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_payment_banks', function (Blueprint $table) {
            $table->increments('id');
            $table->string('account_number');
            $table->string('bank_name');
            $table->string('swift_code_bsb');
            $table->string('beneficiary_name');
            $table->string('intermediary_bank')->nullable();

            $table->unsignedInteger('payment_gateway_id');
            $table->foreign('payment_gateway_id')->references('id')->on('payment_gateways')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('application_id')->index();
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade')->onUpdate('cascade');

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
        Schema::dropIfExists('app_payment_banks');
    }
}
